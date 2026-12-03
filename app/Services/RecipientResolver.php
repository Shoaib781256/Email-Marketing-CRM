<?php

namespace App\Services;

use App\Models\CampaignRecipient;
use App\Models\Contact;
use App\Models\EmailCampaign;
use App\Models\EmailSuppression;
use App\Models\Lead;
use Illuminate\Http\UploadedFile;

class RecipientResolver
{
    /**
     * Collect, validate, deduplicate, and filter suppressed/unsubscribed recipients.
     *
     * @return array{
     *     valid: array<int, array<string, mixed>>,
     *     excluded: array<int, array<string, mixed>>,
     *     invalid: array<int, string>
     * }
     */
    public function resolve(
        int $companyId,
        array $contactIds = [],
        array $leadIds = [],
        ?UploadedFile $csvFile = null,
        ?string $manualEmails = null,
        ?string $defaultCompanyName = null
    ): array {
        $candidates = [];

        if ($contactIds !== []) {
            $contacts = Contact::where('company_id', $companyId)
                ->whereIn('id', $contactIds)
                ->get();

            foreach ($contacts as $contact) {
                $candidates[] = [
                    'email' => $contact->email,
                    'name' => $contact->name,
                    'company_name' => $contact->company_name ?: $defaultCompanyName,
                    'source_type' => 'contact',
                    'source_id' => $contact->id,
                    'local_excluded' => $contact->is_unsubscribed ? 'Unsubscribed contact' : ($contact->is_suppressed ? 'Suppressed contact' : null),
                ];
            }
        }

        if ($leadIds !== []) {
            $leads = Lead::where('company_id', $companyId)
                ->whereIn('id', $leadIds)
                ->get();

            foreach ($leads as $lead) {
                $candidates[] = [
                    'email' => $lead->email,
                    'name' => $lead->name,
                    'company_name' => $lead->company_name ?: $defaultCompanyName,
                    'source_type' => 'lead',
                    'source_id' => $lead->id,
                    'local_excluded' => $lead->is_unsubscribed ? 'Unsubscribed lead' : ($lead->is_suppressed ? 'Suppressed lead' : null),
                ];
            }
        }

        if ($csvFile !== null) {
            foreach ($this->parseCsv($csvFile, $defaultCompanyName) as $row) {
                $candidates[] = $row;
            }
        }

        if ($manualEmails !== null && trim($manualEmails) !== '') {
            foreach ($this->parseManualEmails($manualEmails, $defaultCompanyName) as $row) {
                $candidates[] = $row;
            }
        }

        // Build suppression lookup for the company
        $suppressedMap = EmailSuppression::where('company_id', $companyId)
            ->pluck('reason', 'email')
            ->mapWithKeys(fn ($reason, $email) => [strtolower(trim($email)) => ucfirst($reason)])
            ->all();

        $unsubscribedContacts = Contact::where('company_id', $companyId)
            ->where(fn ($q) => $q->where('is_unsubscribed', true)->orWhere('is_suppressed', true))
            ->pluck('email')
            ->map(fn ($e) => strtolower(trim($e)))
            ->flip()
            ->all();

        $unsubscribedLeads = Lead::where('company_id', $companyId)
            ->where(fn ($q) => $q->where('is_unsubscribed', true)->orWhere('is_suppressed', true))
            ->pluck('email')
            ->map(fn ($e) => strtolower(trim($e)))
            ->flip()
            ->all();

        $seen = [];
        $valid = [];
        $excluded = [];
        $invalid = [];

        foreach ($candidates as $candidate) {
            $rawEmail = trim((string) ($candidate['email'] ?? ''));
            $email = strtolower($rawEmail);

            if ($email === '') {
                continue;
            }

            if (! filter_var($email, FILTER_VALIDATE_EMAIL)) {
                $invalid[] = $rawEmail;
                continue;
            }

            // Deduplicate per campaign
            if (isset($seen[$email])) {
                continue;
            }
            $seen[$email] = true;

            $reason = $candidate['local_excluded'] ?? null;
            if (! $reason && isset($suppressedMap[$email])) {
                $reason = 'Suppressed (' . $suppressedMap[$email] . ')';
            } elseif (! $reason && isset($unsubscribedContacts[$email])) {
                $reason = 'Unsubscribed / suppressed contact';
            } elseif (! $reason && isset($unsubscribedLeads[$email])) {
                $reason = 'Unsubscribed / suppressed lead';
            }

            $record = [
                'email' => $email,
                'name' => $candidate['name'] ?: null,
                'company_name' => $candidate['company_name'] ?: $defaultCompanyName,
                'source_type' => $candidate['source_type'],
                'source_id' => $candidate['source_id'] ?? null,
            ];

            if ($reason !== null) {
                $record['exclusion_reason'] = $reason;
                $excluded[] = $record;
            } else {
                $valid[] = $record;
            }
        }

        return [
            'valid' => $valid,
            'excluded' => $excluded,
            'invalid' => array_values(array_unique($invalid)),
        ];
    }

    public function syncCampaignRecipients(EmailCampaign $campaign, array $resolved): void
    {
        $campaign->recipients()->delete();

        $now = now();
        $rows = [];

        foreach ($resolved['valid'] as $item) {
            $rows[] = array_merge($item, [
                'campaign_id' => $campaign->id,
                'status' => CampaignRecipient::STATUS_PENDING,
                'exclusion_reason' => null,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach ($resolved['excluded'] as $item) {
            $rows[] = array_merge($item, [
                'campaign_id' => $campaign->id,
                'status' => CampaignRecipient::STATUS_EXCLUDED,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }

        foreach (array_chunk($rows, 200) as $chunk) {
            CampaignRecipient::insert($chunk);
        }

        $campaign->refreshCounts();
    }

    private function parseCsv(UploadedFile $file, ?string $defaultCompanyName): array
    {
        $results = [];
        $handle = fopen($file->getRealPath(), 'r');
        if ($handle === false) {
            return [];
        }

        $header = fgetcsv($handle);
        if ($header === false) {
            fclose($handle);
            return [];
        }

        $normalizedHeader = array_map(fn ($col) => strtolower(trim((string) $col)), $header);
        $hasEmailHeader = in_array('email', $normalizedHeader, true);

        if (! $hasEmailHeader) {
            // Treat first row as data if no header named "email"
            $emailCol = $this->findEmailInRow($header);
            if ($emailCol !== null) {
                $results[] = [
                    'email' => $header[$emailCol],
                    'name' => $header[0] !== $header[$emailCol] ? trim((string) $header[0]) : null,
                    'company_name' => $defaultCompanyName,
                    'source_type' => 'csv',
                    'source_id' => null,
                ];
            }
        }

        $emailIdx = $hasEmailHeader ? array_search('email', $normalizedHeader, true) : 0;
        $nameIdx = $hasEmailHeader ? array_search('name', $normalizedHeader, true) : false;
        $companyIdx = $hasEmailHeader ? array_search('company_name', $normalizedHeader, true) : false;

        while (($row = fgetcsv($handle)) !== false) {
            $email = $row[$emailIdx] ?? null;
            if (! $email && ! $hasEmailHeader) {
                $found = $this->findEmailInRow($row);
                $email = $found !== null ? $row[$found] : null;
            }
            if (! $email) {
                continue;
            }

            $results[] = [
                'email' => trim((string) $email),
                'name' => $nameIdx !== false && isset($row[$nameIdx]) ? trim((string) $row[$nameIdx]) : null,
                'company_name' => ($companyIdx !== false && isset($row[$companyIdx]) && trim((string) $row[$companyIdx]) !== '')
                    ? trim((string) $row[$companyIdx])
                    : $defaultCompanyName,
                'source_type' => 'csv',
                'source_id' => null,
            ];
        }

        fclose($handle);
        return $results;
    }

    private function findEmailInRow(array $row): ?int
    {
        foreach ($row as $idx => $value) {
            if (filter_var(trim((string) $value), FILTER_VALIDATE_EMAIL)) {
                return (int) $idx;
            }
        }
        return null;
    }

    private function parseManualEmails(string $manualEmails, ?string $defaultCompanyName): array
    {
        $parts = preg_split('/[\r\n,;]+/', $manualEmails) ?: [];
        $results = [];

        foreach ($parts as $part) {
            $entry = trim($part);
            if ($entry === '') {
                continue;
            }

            $name = null;
            $email = $entry;

            if (preg_match('/^(.+?)\s*<([^>]+)>$/', $entry, $matches)) {
                $name = trim($matches[1], " \t\"'");
                $email = trim($matches[2]);
            }

            $results[] = [
                'email' => $email,
                'name' => $name,
                'company_name' => $defaultCompanyName,
                'source_type' => 'manual',
                'source_id' => null,
            ];
        }

        return $results;
    }
}
