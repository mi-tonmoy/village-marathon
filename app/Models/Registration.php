<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\SoftDeletes;

#[Fillable([
    'registration_code', 'full_name', 'phone', 'email', 'gender', 'dob', 'nid',
    'address', 'emergency_name', 'emergency_phone', 'race_category_id', 'tshirt_size',
    'amount', 'bkash_sender_number', 'bkash_trx_id', 'payment_screenshot_path',
    'payment_status', 'payment_note', 'rejection_reason', 'bib_number', 'bib_sent_at',
    'approved_by', 'approved_at', 'checked_in_at', 'consent', 'event_year',
])]
class Registration extends Model
{
    use HasFactory, SoftDeletes;

    protected function casts(): array
    {
        return [
            'dob' => 'date',
            'amount' => 'integer',
            'consent' => 'boolean',
            'event_year' => 'integer',
            'bib_sent_at' => 'datetime',
            'approved_at' => 'datetime',
            'checked_in_at' => 'datetime',
        ];
    }

    public function raceCategory(): BelongsTo
    {
        return $this->belongsTo(RaceCategory::class);
    }

    public function approver(): BelongsTo
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    public function scopeActive(Builder $query): Builder
    {
        return $query->whereIn('payment_status', ['pending', 'approved']);
    }

    public function scopePending(Builder $query): Builder
    {
        return $query->where('payment_status', 'pending');
    }

    public function scopeApproved(Builder $query): Builder
    {
        return $query->where('payment_status', 'approved');
    }

    public function scopeRejected(Builder $query): Builder
    {
        return $query->where('payment_status', 'rejected');
    }

    public function scopeForYear(Builder $query, int $year): Builder
    {
        return $query->where('event_year', $year);
    }

    public function getStatusLabelAttribute(): string
    {
        return match ($this->payment_status) {
            'approved' => 'অনুমোদিত',
            'rejected' => 'বাতিল',
            default => 'অপেক্ষমাণ',
        };
    }

    public function getGenderLabelAttribute(): string
    {
        return match ($this->gender) {
            'male' => 'পুরুষ',
            'female' => 'মহিলা',
            default => 'অন্যান্য',
        };
    }

    public function getHasBibAttribute(): bool
    {
        return ! empty($this->bib_number);
    }
}
