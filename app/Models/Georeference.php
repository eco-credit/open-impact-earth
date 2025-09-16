<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Georeference extends Model
{
    use HasFactory;

    protected $fillable = [
    	'latitude',
    	'longitude',
    	'tenure',
    	'type',
    	'land_area_id',
    	'land_manager_id',
        'output_id',
        'import_timestamp',
        'name',
        'centre',
    ];

    // Belongs to land area
    public function landArea() : BelongsTo
    {
        return $this->belongsTo(LandArea::class);
    }

    // can be the centre of a land area in this case has one land area
    public function hasLandArea() : HasOne
    {
        return $this->hasOne(LandArea::class);
    }

    public function landManager() : BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function output() : BelongsTo
    {
        return $this->belongsTo(Output::class);
    }
}
