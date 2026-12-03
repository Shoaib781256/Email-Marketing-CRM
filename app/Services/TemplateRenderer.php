<?php

namespace App\Services;

class TemplateRenderer
{
    public const AVAILABLE_VARIABLES = [
        '{{contact_name}}' => 'Recipient full name',
        '{{contact_email}}' => 'Recipient email address',
        '{{company_name}}' => 'Recipient or CRM company name',
    ];

    public function render(string $content, array $variables = []): string
    {
        $map = [
            'contact_name' => (string) ($variables['contact_name'] ?? 'Valued Contact'),
            'contact_email' => (string) ($variables['contact_email'] ?? 'contact@example.com'),
            'company_name' => (string) ($variables['company_name'] ?? 'Your Company'),
        ];

        return (string) preg_replace_callback(
            '/\{\{\s*(contact_name|contact_email|company_name)\s*\}\}/i',
            fn (array $matches): string => $map[strtolower($matches[1])] ?? $matches[0],
            $content
        );
    }

    public function sampleVariables(?string $companyName = null): array
    {
        return [
            'contact_name' => 'Sarah Connor',
            'contact_email' => 'sarah.connor@example.com',
            'company_name' => $companyName ?: 'Cyberdyne Systems',
        ];
    }
}
