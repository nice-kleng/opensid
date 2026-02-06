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
        Schema::create('perangkat_desa', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('nama_gelar'); // Nama + Gelar
            $table->string('niap')->nullable(); // Nomor Induk Aparatur Pemerintah Desa
            $table->string('nip')->nullable(); // Jika PNS
            $table->string('jabatan'); // Kepala Desa, Sekdes, dll
            $table->enum('status_jabatan', ['definitif', 'plh', 'plt', 'penjabat'])->default('definitif');
            $table->string('foto')->nullable();
            $table->integer('urutan')->default(99); // Untuk sorting bagan
            $table->boolean('status_aktif')->default(true);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('perangkat_desa');
    }
};
