<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class EmailCampaign extends Model
{
    use HasFactory;

    public const STATUS_DRAFT = 'draft';
    public const STATUS_SCHEDULED = 'scheduled';
    public const STATUS_QUEUED = 'queued';
    public const STATUS_SENDING = 'sending';
    public const STATUS_PAUSED = 'paused';
    public const STATUS_COMPLETED = 'completed';
    public const STATUS_CANCELLED = 'cancelled';
    public const STATUS_FAILED = 'failed';

    protected $fillable = [
        'company_id',
        'email_template_id',
        'name',
        'subject',
        'sender_name',
        'sender_email',
        'html_content',
        'status',
        'scheduled_at',
        'timezone',
        'sending_started_at',
        'sending_completed_at',
        'total_recipients',
        'excluded_recipients',
        'processed_count',
        'sent_count',
        'delivered_count',
        'failed_count',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'scheduled_at' => 'datetime',
            'sending_started_at' => 'datetime',
            'sending_completed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function template(): BelongsTo
    {
        return $this->belongsTo(EmailTemplate::class, 'email_template_id');
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function recipients(): HasMany
    {
        return $this->hasMany(CampaignRecipient::class, 'campaign_id');
    }

    public function progressPercentage(): int
    {
        if ($this->total_recipients <= 0) {
            return 0;
        }

        return (int) min(100, round(($this->processed_count / $this->total_recipients) * 100));
    }

    public function isEditable(): bool
    {
        return in_array($this->status, [self::STATUS_DRAFT, self::STATUS_SCHEDULED], true);
    }

    public function canBePaused(): bool
    {
        return in_array($this->status, [self::STATUS_QUEUED, self::STATUS_SENDING], true);
    }

    public function canBeCancelled(): bool
    {
        return in_array($this->status, [self::STATUS_SCHEDULED, self::STATUS_QUEUED, self::STATUS_SENDING, self::STATUS_PAUSED], true);
    }

    public function refreshCounts(): void
    {
        $counts = $this->recipients()
            ->selectRaw("
                COUNT(CASE WHEN status != 'excluded' THEN 1 END) as total_active,
                COUNT(CASE WHEN status = 'excluded' THEN 1 END) as excluded_cnt,
                COUNT(CASE WHEN status IN ('sent', 'delivered', 'failed') THEN 1 END) as processed_cnt,
                COUNT(CASE WHEN status IN ('sent', 'delivered') THEN 1 END) as sent_cnt,
                COUNT(CASE WHEN status = 'delivered' THEN 1 END) as delivered_cnt,
                COUNT(CASE WHEN status = 'failed' THEN 1 END) as failed_cnt,
                COUNT(CASE WHEN status IN ('pending', 'queued', 'processing') THEN 1 END) as remaining_cnt
            ")
            ->first();

        $this->total_recipients = (int) ($counts->total_active ?? 0);
        $this->excluded_recipients = (int) ($counts->excluded_cnt ?? 0);
        $this->processed_count = (int) ($counts->processed_cnt ?? 0);
        $this->sent_count = (int) ($counts->sent_cnt ?? 0);
        $this->delivered_count = (int) ($counts->delivered_cnt ?? 0);
        $this->failed_count = (int) ($counts->failed_cnt ?? 0);

        if ((int) ($counts->remaining_cnt ?? 0) === 0
            && in_array($this->status, [self::STATUS_QUEUED, self::STATUS_SENDING], true)
            && $this->total_recipients > 0
        ) {
            $this->status = ($this->failed_count === $this->total_recipients)
                ? self::STATUS_FAILED
                : self::STATUS_COMPLETED;
            $this->sending_completed_at = now();
        }

        $this->save();
    }
}
