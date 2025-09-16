<?php

use App\Enums\FundingBasisEnum;
use App\Models\ImpactReport;
use App\Models\Organization;
use App\Models\User;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('outputs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('code')->nullable();
            $table->string('location')->nullable();
            $table->enum('funding_basis', FundingBasisEnum::values());
            $table->string('reference_number')->nullable();
            $table->string('target_sector')->nullable();
            $table->string('land_directly_controlled')->nullable();
            $table->string('slug');
            $table->foreignIdFor(User::class, 'project_manager_id')->nullable()->constrained('users')->onDelete('set null');
            $table->foreignIdFor(User::class, 'created_by');
            $table->foreignIdFor(Organization::class);
            $table->foreignIdFor(ImpactReport::class)->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('outputs');
    }
};
