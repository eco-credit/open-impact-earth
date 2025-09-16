<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Organization extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'address',
        'phone',
        'email',
        'logo',
        'type',
        'currency',
    ];

    public function outputs(): HasMany
    {
        return $this->hasMany(Output::class);
    }

    public function systemUsers(): HasMany
    {
        return $this->hasMany(User::class)->systemUsers();
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    public function fieldOfficers(): HasMany
    {
        return $this->hasMany(User::class)->fieldOfficers();
    }
}
