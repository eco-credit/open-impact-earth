<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;

use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Laravel\Sanctum\HasApiTokens;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

// use TadgKeatingWebb\EcoCreditModule\Models\TransactionTrait;

class User extends Authenticatable
{
    use HasApiTokens, HasFactory, HasSlug, Notifiable/* , TransactionTrait */;

    /**
     * The attributes that are mass assignable.
     *
     * @var array<int, string>
     */
    protected $fillable = [
        'first_name',
        'last_name',
        'field_officer_id',
        'unique_identifier',
        'output_id',
        'organization_id',
        'role',
        'email',
        'password',
        'consent',
        'data_processing',
        'data_sharing',
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var array<int, string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
            'role' => RoleEnum::class,
            'consent' => 'boolean',
            'data_processing' => 'boolean',
            'data_sharing' => 'boolean',
        ];
    }

    /**
     * Get the options for generating the slug.
     */
    public function getSlugOptions(): SlugOptions
    {
        return SlugOptions::create()
            ->generateSlugsFrom('name')
            ->saveSlugsTo('slug');
    }

    /**
     * Get the route key for the model.
     */
    public function getRouteKeyName(): string
    {
        return 'slug';
    }

    public function scopeSystemUsers(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->where('role', RoleEnum::FIELD_OFFICER)
                ->orWhere('role', RoleEnum::PROJECT_MANAGER);
        });
    }

    public function scopeLandManagers(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->where('role', RoleEnum::LAND_MANAGER);
        });
    }

    public function scopeFieldOfficers(Builder $query): Builder
    {
        return $query->where(function ($query) {
            $query->where('role', RoleEnum::FIELD_OFFICER);
        });
    }

    public function getHectaresUnderManagementAttribute(): float
    {
        if (! $this->landAreas) {
            return 0;
        }

        // Sum the hectares under management to 2 decimal places
        return round($this->landAreas->sum('hectares_under_management'), 2);
    }

    public function fieldOfficer(): BelongsTo
    {
        return $this->belongsTo(User::class, 'field_officer_id');
    }

    public function landManagers(): HasMany
    {
        return $this->hasMany(User::class, 'field_officer_id');
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function output(): BelongsTo
    {
        return $this->belongsTo(Output::class);
    }

    public function landAreas(): HasMany
    {
        return $this->hasMany(LandArea::class, 'land_manager_id');
    }

    public function georeferences(): HasMany
    {
        return $this->hasMany(Georeference::class, 'land_manager_id');
    }

    public function scopeFindByRole($query, $roleName)
    {
        return $query->where('role', $roleName);
    }

    public function getNameAttribute(): string
    {
        return $this->first_name.' '.$this->last_name;
    }

    public function isAdmin(): bool
    {
        return $this->role === RoleEnum::ADMIN;
    }
}
