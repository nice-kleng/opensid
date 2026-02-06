<?php

namespace Database\Seeders\Tenants;

use App\Core\Auth\Models\TenantUser;
use App\Core\Tenant\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class TenantSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $tanggalrejo = Tenant::updateOrCreate(
            [
                'kode_desa' => 'tanggalrejo',
            ],
            [
                'nama_desa' => 'Tanggal Rejo',
                'domain' => 'tanggalrejo.opensid.test',
                'status' => 'active',
            ]
        );
        TenantUser::updateOrCreate(
            [
                'tenant_id' => $tanggalrejo->id,
                'email' => 'admin.tanggalrejo@opensid.test',
            ],
            [
                'name' => 'Admin',
                'email' => 'admin.tanggalrejo@opensid.test',
                'password' => Hash::make('password'),
                'phone' => '08123456789',
                'is_active' => true,
            ]
        );
    }
}
