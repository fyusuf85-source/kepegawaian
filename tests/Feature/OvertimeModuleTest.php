<?php

namespace Tests\Feature;

use App\Models\AttendanceOvertime;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class OvertimeModuleTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
    }

    private function user(string $username): User
    {
        return User::where('username', $username)->firstOrFail();
    }

    private function makeOvertime(User $owner, array $overrides = []): AttendanceOvertime
    {
        return AttendanceOvertime::create(array_merge([
            'employee_id' => $owner->employee_id,
            'work_date' => now('Asia/Jakarta')->toDateString(),
            'hours' => 2,
            'status' => 'menunggu',
            'reason' => 'Menyelesaikan laporan bulanan',
        ], $overrides));
    }

    public function test_pegawai_dapat_mengajukan_lembur(): void
    {
        $pegawai = $this->user('pegawai.demo');

        $this->actingAs($pegawai)->get(route('overtime.index'))->assertOk();
        $this->actingAs($pegawai)->get(route('overtime.create'))->assertOk();

        $response = $this->actingAs($pegawai)->post(route('overtime.store'), [
            'work_date' => now('Asia/Jakarta')->toDateString(),
            'hours' => 2,
            'reason' => 'Menyelesaikan laporan bulanan',
        ]);

        $overtime = AttendanceOvertime::firstOrFail();
        $response->assertRedirect(route('overtime.show', $overtime));
        $this->assertSame($pegawai->employee_id, $overtime->employee_id);
        $this->assertSame('menunggu', $overtime->status);
        $this->assertSame('2.00', $overtime->hours);
    }

    public function test_atasan_langsung_dapat_menyetujui_lembur_bawahan(): void
    {
        $pegawai = $this->user('pegawai.demo');
        $kepala = $this->user('kepala.demo');
        $overtime = $this->makeOvertime($pegawai);

        $this->actingAs($kepala)
            ->post(route('overtime.approve', $overtime))
            ->assertRedirect();

        $overtime->refresh();
        $this->assertSame('disetujui', $overtime->status);
        $this->assertSame($kepala->id, $overtime->approved_by);
        $this->assertNotNull($overtime->approved_at);
    }

    public function test_hrd_dapat_menolak_lembur(): void
    {
        $pegawai = $this->user('pegawai.demo');
        $hrd = $this->user('hrd.demo');
        $overtime = $this->makeOvertime($pegawai);

        $this->actingAs($hrd)->get(route('overtime.show', $overtime))->assertOk();

        $response = $this->actingAs($hrd)->post(route('overtime.reject', $overtime), [
            'reason' => 'Tidak ada kebutuhan lembur',
        ]);

        $response->assertRedirect();
        $overtime->refresh();
        $this->assertSame('ditolak', $overtime->status);
        $this->assertSame($hrd->id, $overtime->approved_by);
    }

    public function test_pegawai_tidak_dapat_menyetujui_lembur_sendiri(): void
    {
        $pegawai = $this->user('pegawai.demo');
        $overtime = $this->makeOvertime($pegawai);

        $this->actingAs($pegawai)
            ->post(route('overtime.approve', $overtime))
            ->assertForbidden();

        $this->assertSame('menunggu', $overtime->fresh()->status);
    }

    public function test_pemilik_dapat_membatalkan_pengajuan_menunggu(): void
    {
        $pegawai = $this->user('pegawai.demo');
        $overtime = $this->makeOvertime($pegawai);

        $this->actingAs($pegawai)
            ->post(route('overtime.cancel', $overtime))
            ->assertRedirect();

        $this->assertSame('dibatalkan', $overtime->fresh()->status);
    }

    public function test_validasi_tanggal_masa_depan_dan_jam_berlebih(): void
    {
        $pegawai = $this->user('pegawai.demo');

        $this->actingAs($pegawai)->post(route('overtime.store'), [
            'work_date' => now('Asia/Jakarta')->addDay()->toDateString(),
            'hours' => 2,
            'reason' => 'Menyelesaikan laporan bulanan',
        ])->assertSessionHasErrors('work_date');

        $this->actingAs($pegawai)->post(route('overtime.store'), [
            'work_date' => now('Asia/Jakarta')->toDateString(),
            'hours' => 20,
            'reason' => 'Menyelesaikan laporan bulanan',
        ])->assertSessionHasErrors('hours');

        $this->assertSame(0, AttendanceOvertime::count());
    }

    public function test_pengguna_tanpa_izin_tidak_dapat_membuka_lembur(): void
    {
        $user = $this->userWithPermissions([], ['employee_id' => $this->makeEmployee()->id]);

        $this->actingAs($user)->get(route('overtime.index'))->assertForbidden();
    }
}
