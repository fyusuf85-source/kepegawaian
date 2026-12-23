<?php

namespace Tests\Feature;

use App\Models\ApprovalInstance;
use App\Models\Attendance;
use App\Models\Employee;
use App\Models\LeaveBalance;
use App\Models\LeaveRequest;
use App\Models\LeaveType;
use App\Models\PayrollPeriod;
use App\Models\Payslip;
use App\Models\User;
use App\Models\WorkLocation;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class EndToEndFlowTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->seed(DatabaseSeeder::class);
        $this->confirmPayrollConfiguration();
        Storage::fake('local');
        Carbon::setTestNow(Carbon::parse('2026-03-02 06:50:00', 'Asia/Jakarta'));
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();

        parent::tearDown();
    }

    public function test_alur_penuh_pegawai_dari_login_presensi_cuti_payroll_sampai_slip_gaji(): void
    {
        // 1. Login pegawai
        $pegawai = User::where('username', 'pegawai.demo')->firstOrFail();
        $employee = $pegawai->employee;

        $this->post('/login', [
            'username' => 'pegawai.demo',
            'password' => 'Demo#2026',
        ])->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($pegawai);

        // 2. Presensi masuk dan pulang
        $location = $employee->workLocation;
        $this->post(route('attendance.check-in'), [
            'lat' => (string) $location->latitude,
            'lng' => (string) $location->longitude,
            'accuracy_m' => '15',
            'idempotency_key' => '11111111-1111-4111-8111-111111111111',
            'photo' => UploadedFile::fake()->image('selfie.jpg', 640, 480),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $attendance = Attendance::query()
            ->where('employee_id', $employee->id)
            ->whereDate('work_date', '2026-03-02')
            ->firstOrFail();
        $this->assertSame('hadir', $attendance->status);
        $this->assertNotNull($attendance->check_in_at);

        Carbon::setTestNow(Carbon::parse('2026-03-02 16:05:00', 'Asia/Jakarta'));
        $this->post(route('attendance.check-out'), [
            'lat' => (string) $location->latitude,
            'lng' => (string) $location->longitude,
            'accuracy_m' => '15',
            'idempotency_key' => '22222222-2222-4222-8222-222222222222',
            'photo' => UploadedFile::fake()->image('selfie-pulang.jpg', 640, 480),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $this->assertNotNull($attendance->fresh()->check_out_at);

        // 3. Pengajuan cuti dua hari kerja
        $cuti = LeaveType::where('code', 'cuti_tahunan')->firstOrFail();

        $response = $this->post(route('leave.store'), [
            'leave_type_id' => $cuti->id,
            'start_date' => '2026-03-03',
            'end_date' => '2026-03-04',
            'reason' => 'Keperluan keluarga di luar kota.',
        ]);
        $response->assertSessionHasNoErrors();

        $leave = LeaveRequest::query()->where('employee_id', $employee->id)->latest('id')->firstOrFail();
        $this->assertSame('menunggu_atasan', $leave->status);
        $this->assertSame(2, $leave->total_days);

        // 4. Persetujuan atasan langsung lalu HRD
        $kepala = User::where('username', 'kepala.demo')->firstOrFail();
        $hrd = User::where('username', 'hrd.demo')->firstOrFail();

        $this->actingAs($kepala)
            ->post(route('leave.approve-supervisor', $leave), ['note' => 'Disetujui atasan.'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame('menunggu_hrd', $leave->fresh()->status);

        $this->actingAs($hrd)
            ->post(route('leave.approve-hrd', $leave), ['note' => 'Disetujui HRD.'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame('disetujui', $leave->fresh()->status);

        $balance = LeaveBalance::query()
            ->where('employee_id', $employee->id)
            ->where('leave_type_id', $cuti->id)
            ->where('year', 2026)
            ->firstOrFail();
        $this->assertSame(2.0, (float) $balance->used_days);
        $this->assertSame(10.0, $balance->remainingDays());

        // 5. Payroll bulanan: snapshot, hitung, persetujuan berjenjang, kunci
        $keuangan = User::where('username', 'keuangan.demo')->firstOrFail();
        $pimpinan = User::where('username', 'pimpinan.demo')->firstOrFail();

        $this->actingAs($keuangan)->post(route('payroll.store'), [
            'code' => '2026-03',
            'start_date' => '2026-03-01',
            'end_date' => '2026-03-31',
            'payment_date' => '2026-04-01',
            'notes' => 'Payroll E2E',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $period = PayrollPeriod::query()->where('code', '2026-03')->firstOrFail();

        $this->actingAs($keuangan)
            ->post(route('payroll.snapshot', $period))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame('dihitung', $period->fresh()->status);

        $this->actingAs($keuangan)
            ->post(route('payroll.calculate', $period))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertDatabaseHas('payroll_runs', [
            'payroll_period_id' => $period->id,
            'version' => 1,
        ]);

        $this->actingAs($hrd)
            ->post(route('payroll.submit', $period))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame('verifikasi_hrd', $period->fresh()->status);

        $instance = ApprovalInstance::query()
            ->where('subject_type', $period->getMorphClass())
            ->where('subject_id', $period->id)
            ->latest('id')
            ->firstOrFail();

        $this->actingAs($keuangan)
            ->post(route('approvals.approve', $instance), ['note' => 'OK Keuangan'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame(2, $instance->fresh()->current_step);

        $this->actingAs($pimpinan)
            ->post(route('approvals.approve', $instance), ['note' => 'OK Pimpinan'])
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $this->assertSame('disetujui', $instance->fresh()->status);
        $this->assertSame('disetujui', $period->fresh()->status);

        $run = $period->runs()->latest('version')->firstOrFail();
        $this->assertSame('final', $run->status);

        $this->actingAs($keuangan)
            ->post(route('payroll.lock', $period))
            ->assertRedirect()
            ->assertSessionHasNoErrors();
        $this->assertSame('dikunci', $period->fresh()->status);

        // 6. Generate slip gaji dan unduh slip sendiri
        $this->actingAs($keuangan)
            ->post(route('payroll.payslips.generate', $period))
            ->assertRedirect()
            ->assertSessionHasNoErrors();

        $slip = Payslip::query()
            ->where('payroll_period_id', $period->id)
            ->where('employee_id', $employee->id)
            ->firstOrFail();
        Storage::disk('local')->assertExists($slip->file_path);

        $this->actingAs($pegawai)
            ->get(route('payslips.index'))
            ->assertOk()
            ->assertSee('2026-03');

        $this->actingAs($pegawai)
            ->get(route('payslips.download', $slip))
            ->assertOk()
            ->assertHeader('content-type', 'application/pdf');

        // Pegawai tidak boleh mengakses modul payroll internal
        $this->actingAs($pegawai)->get(route('payroll.index'))->assertForbidden();
    }
}
