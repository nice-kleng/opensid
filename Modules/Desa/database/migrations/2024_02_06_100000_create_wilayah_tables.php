<?php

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
        // 1. Wilayah Dusun
        Schema::create('wilayah_dusun', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('nama_dusun');
            $table->string('kepala_dusun')->nullable();
            $table->timestamps();
        });

        // 2. Wilayah RW
        Schema::create('wilayah_rw', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('dusun_id')->constrained('wilayah_dusun')->cascadeOnDelete();
            $table->string('no_rw'); // e.g., '01'
            $table->string('ketua_rw')->nullable();
            $table->timestamps();
        });

        // 3. Wilayah RT
        Schema::create('wilayah_rt', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->foreignId('rw_id')->constrained('wilayah_rw')->cascadeOnDelete();
            $table->string('no_rt'); // e.g., '001'
            $table->string('ketua_rt')->nullable();
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('wilayah_rt');
        Schema::dropIfExists('wilayah_rw');
        Schema::dropIfExists('wilayah_dusun');
    }
};
