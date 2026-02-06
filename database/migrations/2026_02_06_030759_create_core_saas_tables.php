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
        // 1. SYSTEM CORE: Platform Admin / Owner
        // Ini adalah user "Super Admin" yang mengelola seluruh sistem
        // Login di domain utama (app.domain.com)
        Schema::create('platform_users', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('email')->unique();
            $table->string('password');
            $table->string('role')->default('admin'); // owner, support, finance
            $table->rememberToken();
            $table->timestamps();
        });

        // 2. SYSTEM CORE: Plans (Paket Langganan)
        // Menyimpan daftar paket: Basic, Pro, Enterprise
        Schema::create('plans', function (Blueprint $table) {
            $table->id();
            $table->string('name'); // Basic, Pro
            $table->decimal('price', 15, 2)->default(0);
            $table->integer('duration_days')->default(30); // 30 hari, 365 hari
            $table->boolean('is_active')->default(true);
            $table->timestamps();
        });

        // 3. SYSTEM CORE: Plan Features (Limitasi per Paket)
        // Mengatur hak akses modul dan limit kuota per paket
        // Contoh:
        // - module.bansos = true (Boleh akses)
        // - limit.users = 5 (Maksimal 5 user)
        Schema::create('plan_features', function (Blueprint $table) {
            $table->id();
            $table->foreignId('plan_id')->constrained()->cascadeOnDelete();
            $table->string('feature_code'); // module.bansos, limit.users
            $table->string('value'); // "true", "5", "-1" (unlimited)
            $table->timestamps();

            $table->unique(['plan_id', 'feature_code']);
        });

        // 4. CORE TENANCY: Tenants (Desa)
        // Data pelanggan (Desa)
        Schema::create('tenants', function (Blueprint $table) {
            $table->id();
            $table->string('kode_desa')->unique(); // Subdomain (jambudipa)
            $table->string('nama_desa');

            // Domain custom (opsional)
            $table->string('domain')->nullable()->unique(); // desajambudipa.id

            // Paket yang aktif saat ini
            $table->foreignId('plan_id')->nullable()->constrained('plans')->nullOnDelete();
            $table->date('expired_at')->nullable(); // Kapan langganan habis

            $table->enum('status', ['active', 'suspended', 'inactive'])->default('active');

            // Meta settings (Logo, Theme, dll)
            $table->json('settings')->nullable();

            $table->timestamps();
        });

        // 5. CORE TENANCY: Tenant Users (User Desa)
        // User yang login di subdomain desa
        // Wajib punya tenant_id
        Schema::create('tenant_users', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();

            $table->string('name');
            $table->string('email'); // Email boleh sama antar desa, asalkan unik per desa?
                                     // Strategi: Email unik secara global untuk memudahkan recovery password
            $table->string('password');
            $table->string('phone')->nullable();

            $table->boolean('is_active')->default(true);
            $table->rememberToken();
            $table->timestamps();

            // Unsur unik: Email harus unik di seluruh sistem SaaS (Best Practice)
            // Atau: Email unik per Tenant? (Kalau per tenant, user susah login di banyak desa)
            // Kita pakai unik global untuk kesederhanaan autentikasi
            $table->unique('email');
        });

        // 6. CORE TENANCY: Custom Domain Map (Opsional, support banyak domain)
        Schema::create('domains', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tenant_id')->constrained('tenants')->cascadeOnDelete();
            $table->string('domain')->unique();
            $table->boolean('is_primary')->default(false);
            $table->boolean('is_verified')->default(false);
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('domains');
        Schema::dropIfExists('tenant_users');
        Schema::dropIfExists('tenants');
        Schema::dropIfExists('plan_features');
        Schema::dropIfExists('plans');
        Schema::dropIfExists('platform_users');
    }
};
