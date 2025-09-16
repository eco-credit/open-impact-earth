<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ImpactReportDatum extends Model
{
    use HasFactory;

    protected $casts = [
        'years' => 'array',
    ];

    protected $fillable = [
        'impact_report_id',
        'type',
        'co2_ha',
        'number_of_trees',
        'number_of_people',
        'basis_of_assumption',
        'years',
    ];

    public function impactReport(): BelongsTo
    {
        return $this->belongsTo(ImpactReport::class);
    }
}
