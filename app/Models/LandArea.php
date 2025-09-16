<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class LandArea extends Model
{
    use HasFactory;
    
    protected $fillable = [
        'units',
        'value',
    	'land_manager_id',
        'georeference_id',
        'milestone_id',
        'output_id',
        'import_timestamp',
    ];

    public function getSizeAttribute() : float 
    {
        if ($this->units === 'hectares') {
            return $this->value/10000;
        }

        // Default to acres
        return $this->value/4046.86;
    }

    public function getHectaresUnderManagementAttribute(): float
    {
        if ($this->units === 'hectares') {
            return $this->value;
        }

        // Default to acres
        return $this->value * 2.47105;
    }

    public function landManager() : BelongsTo 
    {
        return $this->belongsTo(User::class);
    }

    public function georeferences() : HasMany 
    {
        return $this->hasMany(Georeference::class);
    }

    public function milestone() : BelongsTo 
    {
        return $this->belongsTo(Milestone::class);
    }

    public function output() : BelongsTo 
    {
        return $this->belongsTo(Output::class);
    }

    public function centre() : BelongsTo 
    {
        return $this->belongsTo(Georeference::class, 'georeference_id');
    }

}
