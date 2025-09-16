<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->boolean('consent')->default(false)->after('remember_token');
            $table->boolean('data_processing')->default(false)->after('consent');
            $table->boolean('data_sharing')->default(false)->after('data_processing');
        });
    }

    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropColumn(['consent', 'data_processing', 'data_sharing']);
        });
    }
}; 