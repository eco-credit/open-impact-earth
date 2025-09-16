<?php

use App\Enums\RoleEnum;
use App\Models\Organization;
use App\Models\Output;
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
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->string('first_name');
            $table->string('last_name');
            $table->string('email');
            $table->string('dob')->nullable();
            $table->string('unique_identifier')->unique()->nullable();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password')->nullable();
            $table->string('group')->nullable();
            $table->string('product')->nullable();
            $table->boolean('suspended')->default(0);
            $table->enum('role', RoleEnum::values());
            $table->string('location')->nullable();
            $table->string('position')->nullable();
            $table->string('telephone_number')->nullable();
            // update to enum
            $table->string('gender')->nullable();
            // update to enum
            $table->string('livelihood')->nullable();
            $table->foreignIdFor(Organization::class)->nullable();
            $table->foreignIdFor(Output::class)->nullable();
            $table->unsignedBigInteger('field_officer_id')->nullable();
            $table->foreign('field_officer_id')->references('id')->on('users')->onDelete('set null');
            $table->string('slug');
            $table->string('code')->nullable();
            $table->rememberToken();
            $table->timestamps();
        });

        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->string('email')->primary();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('users');
        Schema::dropIfExists('password_reset_tokens');
        Schema::dropIfExists('sessions');
    }
};
