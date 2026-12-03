<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Queue extends Model
{
    protected $fillable = [
        'queue_number',
        'status',
        'called_by',
    ];

    /**
     * Relasi: antrian ini dipanggil oleh admin siapa
     * Akses: $queue->caller->name
     */
    public function caller(): BelongsTo
    {
        return $this->belongsTo(User::class, 'called_by');
    }

    /**
     * Format nomor: 1 → "A001", 12 → "A012"
     * Akses: $queue->formatted_number
     */
    public function getFormattedNumberAttribute(): string
    {
        return 'A' . str_pad($this->queue_number, 3, '0', STR_PAD_LEFT);
    }
}