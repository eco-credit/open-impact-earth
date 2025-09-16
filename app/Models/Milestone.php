<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Milestone extends Model
{
    use HasFactory;

    public $fillable = [
        'requirement',
        'time',
    ];

    public function output(): HasOne
    {
        return $this->hasOne(Output::class);
    }

    public function milestoneFiles(): HasMany
    {
        return $this->hasMany(MilestoneFile::class);
    }
}
