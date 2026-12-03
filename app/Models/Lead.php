<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Lead extends Model
{
    use HasFactory;

    protected $fillable = [
        'company_id',
        'name',
        'email',
        'phone',
        'company_name',
        'status',
        'source',
        'is_unsubscribed',
        'is_suppressed',
        'unsubscribed_at',
        'created_by',
    ];

    protected function casts(): array
    {
        return [
            'is_unsubscribed' => 'boolean',
            'is_suppressed' => 'boolean',
            'unsubscribed_at' => 'datetime',
        ];
    }

    public function company(): BelongsTo
    {
        return $this->belongsTo(Company::class);
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function isEmailable(): bool
    {
        return ! $this->is_unsubscribed && ! $this->is_suppressed;
    }
}
