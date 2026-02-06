<?php

namespace Database\Seeders;

use Database\Seeders\Tenants\TenantSeeder;
use Illuminate\Database\Seeder;

class CoreSaaSSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $this->call([
            TenantSeeder::class,
        ]);
    }
}
