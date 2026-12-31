<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // K-14: ambang akurasi GPS diterima 20 m — ubah baris yang masih default 100 m.
        DB::table('work_locations')->where('accuracy_threshold_m', 100)->update(['accuracy_threshold_m' => 20]);
        DB::table('settings')->where('key', 'attendance.accuracy_threshold_m')->where('value', '100')->update(['value' => '20']);
        DB::table('settings')->where('key', 'attendance.default_radius_m')->where('value', '100')->update(['value' => '100']);

        // K-13: koordinat lokasi kerja pesantren.
        $this->upsertLocation('PUSAT', 'Kantor Utama', 5.463207, 95.386349, 100);
        $this->upsertLocation('MSU-SD', 'MSU & SD', 5.464107, 95.386320, 100);
        $this->upsertLocation('SMP-MA', 'SMP & MA', 5.463110, 95.386965, 100);
        $this->upsertLocation('SARPRAS', 'Sarana Prasarana', 5.463238, 95.386549, 100);
        $this->upsertLocation('ASRAMA-1', 'Asrama 1', 5.463752, 95.386721, 100);
        $this->upsertLocation('ASRAMA-2', 'Asrama 2', 5.464033, 95.387345, 100);
        $this->upsertLocation('ASRAMA-3', 'Asrama 3', 5.464294, 95.386447, 100);
    }

    public function down(): void
    {
        DB::table('work_locations')
            ->whereIn('code', ['MSU-SD', 'SMP-MA', 'SARPRAS', 'ASRAMA-1', 'ASRAMA-2', 'ASRAMA-3'])
            ->delete();
        DB::table('work_locations')->where('code', 'PUSAT')->update([
            'name' => 'Kantor Pusat (DEMO)',
            'latitude' => -7.4478000,
            'longitude' => 112.7183000,
            'accuracy_threshold_m' => 100,
        ]);
        DB::table('settings')->where('key', 'attendance.accuracy_threshold_m')->where('value', '20')->update(['value' => '100']);
    }

    private function upsertLocation(string $code, string $name, float $lat, float $lng, int $radius): void
    {
        $exists = DB::table('work_locations')->where('code', $code)->first();
        $data = [
            'name' => $name,
            'latitude' => $lat,
            'longitude' => $lng,
            'radius_m' => $radius,
            'accuracy_threshold_m' => 20,
            'is_active' => true,
            'updated_at' => now(),
        ];
        if ($exists) {
            DB::table('work_locations')->where('code', $code)->update($data);
        } else {
            $data['code'] = $code;
            $data['created_at'] = now();
            DB::table('work_locations')->insert($data);
        }
    }
};
