<?php

namespace App\Models;

use App\Enums\FundingBasisEnum;
use App\Enums\RoleEnum;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Spatie\Sluggable\HasSlug;
use Spatie\Sluggable\SlugOptions;

class Output extends Model
{
    use HasFactory;
    use HasSlug;

    protected $fillable = [
        'created_by',
        'name',
        'funding_basis',
        'reference_number',
        'project_manager_id',
        'location',
        'target_sector',
        'user_id',
        'land_indirectly_controlled',
        'organization_id',
        'impact_report_id',
    ];

    protected $casts = [
        'funding_basis' => FundingBasisEnum::class,
    ];

    protected static function boot()
    {
        parent::boot();

        // Todo: Replace with custom middleware
        static::deleting(function ($output) {
            $authorizedUser = auth()->user();

            abort_if(! $authorizedUser || $authorizedUser->organization_id !== $output->organization_id, 403);
        });

        // Todo: Replace with custom middleware
        static::updating(function ($output) {
            $authorizedUser = auth()->user();

            abort_if(! $authorizedUser || $authorizedUser->organization_id !== $output->organization_id, 403);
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

    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id')->where('role', RoleEnum::PROJECT_MANAGER);
    }

    public function fieldOfficers(): HasMany
    {
        return $this->hasMany(User::class)->fieldOfficers();
    }

    public function landManagers(): HasMany
    {
        return $this->hasMany(User::class)->landManagers();
    }

    public function milestones(): HasMany
    {
        return $this->hasMany(Milestone::class);
    }

    public function landAreas(): HasMany
    {
        return $this->hasMany(LandArea::class);
    }

    public function organization(): BelongsTo
    {
        return $this->belongsTo(Organization::class);
    }

    public function impactReport(): HasOne
    {
        return $this->hasOne(ImpactReport::class);
    }

    public function impactArea($year = null)
    {
        if (! $this->impactReport) {
            return 0;
        }

        if (! $year) {
            $year = date('Y');
        }

        $projectYear = $this->projectYear($year);

        $field = 'environmental_management_'.$projectYear;

        if (! $this->impactReport->$field) {
            return 0;
        }

        return $this->impactReport->$field;
    }

    public function projectYear($year = null)
    {
        if (! $this->created_at) {
            return null;
        }

        if (! $year) {
            $year = date('Y');
        }

        $projectYear = $this->created_at->format('Y');

        if ($projectYear == $year) {
            return 1;
        }

        return $year - $projectYear + 1;
    }

    public function sustainablyManaged($monthly = false)
    {
        if (! $this->land_indirectly_controlled && ! $this->impactArea()) {
            return 'n/a';
        }

        if ($monthly) {
            return round($this->land_indirectly_controlled / 12 * $this->impactArea() / 100);
        }

        return round($this->land_indirectly_controlled * $this->impactArea() / 100);
    }
}
