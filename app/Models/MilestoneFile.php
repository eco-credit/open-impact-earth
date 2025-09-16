<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Facades\Storage;

class MilestoneFile extends Model
{
    use HasFactory;

    public $fillable = [
        'milestone_id',
        'land_manager_id',
        'file',
        'file_name',
        'latitude',
        'longitude',
        'pin',
        'type',
        'import_timestamp',
    ];

    public function getUrl(): string
    {
        if ($this->file && Storage::disk('public')->exists($this->file)) {
            return Storage::disk('public')->url($this->file);
        }

        return asset('images/default/milestoneFile.png');
    }
}
