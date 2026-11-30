<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Concerns\HasUuids;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImmunizationRecord extends Model
{
    use HasFactory, HasUuids;

    protected $keyType = 'string';
    public $incrementing = false;

    protected $fillable = [
        'child_id',
        'recorded_by_id',
        'vaccine_name',
        'category',
        'administered_date',
        'batch_number',
        'notes',
    ];

    protected $casts = [
        'administered_date' => 'date',
    ];

    public function child(): BelongsTo
    {
        return $this->belongsTo(Child::class, 'child_id');
    }

    public function recordedBy(): BelongsTo
    {
        return $this->belongsTo(User::class, 'recorded_by_id');
    }

    public function getCategoryLabelAttribute(): string
    {
        return match ($this->category) {
            'imunisasi_dasar' => 'Imunisasi Dasar (0-11 Bln)',
            'imunisasi_lanjutan' => 'Imunisasi Lanjutan / Booster',
            'vitamin_a' => 'Suplementasi Vitamin A',
            'obat_cacing' => 'Pencegahan Cacingan',
            default => 'Imunisasi Dasar',
        };
    }

    public function getCategoryBadgeClassAttribute(): string
    {
        return match ($this->category) {
            'imunisasi_lanjutan' => 'bg-indigo-50 text-indigo-800 border-indigo-200',
            'vitamin_a' => 'bg-amber-50 text-amber-800 border-amber-200',
            'obat_cacing' => 'bg-teal-50 text-teal-800 border-teal-200',
            default => 'bg-sky-50 text-sky-800 border-sky-200',
        };
    }
}
