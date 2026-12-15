<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        $seeders = [
            PayrollComponentSeeder::class,
            RolePermissionSeeder::class,
            MasterDataSeeder::class,
            PayrollParameterSeeder::class,
            TaxTerSeeder::class,
            LeaveTypeSeeder::class,
            KpiTemplateSeeder::class,
            DemoDataSeeder::class,
        ];

        // Data tren presensi hanya untuk demo/grafik dashboard, bukan untuk test suite.
        if (! app()->runningUnitTests()) {
            $seeders[] = AttendanceTrendSeeder::class;
        }

        $seeders[] = ApprovalFlowSeeder::class;
        $seeders[] = HrDocumentTemplateSeeder::class;

        $this->call($seeders);
    }
}
