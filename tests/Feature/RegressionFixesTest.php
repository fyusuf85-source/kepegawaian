<?php

namespace Tests\Feature;

use App\Models\PayrollAdjustment;
use App\Models\PayrollPeriod;
use App\Models\Reimbursement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class RegressionFixesTest extends TestCase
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

    private function period(string $code = '2026-11', string $status = 'draft'): PayrollPeriod
    {
        return PayrollPeriod::create([
            'code' => $code,
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'status' => $status,
            'period_type' => 'regular',
        ]);
    }

    public function test_halaman_penyesuaian_payroll_dapat_dibuka(): void
    {
        $keuangan = $this->user('keuangan.demo');

        $this->actingAs($keuangan)
            ->get(route('payroll.adjustments.index'))
            ->assertOk();
    }

    public function test_persetujuan_penyesuaian_menolak_self_approval_dan_periode_terkunci(): void
    {
        $keuangan = $this->user('keuangan.demo');
        $admin = $this->user('admin');
        $pegawai = $this->user('pegawai.demo');
        $period = $this->period();

        $own = PayrollAdjustment::create([
            'payroll_period_id' => $period->id,
            'employee_id' => $pegawai->employee_id,
            'type' => 'penghasilan',
            'amount' => 100000,
            'reason' => 'Uji self approval',
            'status' => 'menunggu',
            'requested_by' => $keuangan->id,
        ]);

        $this->actingAs($keuangan)
            ->post(route('payroll.adjustments.approve', $own))
            ->assertSessionHasErrors('adjustment');
        $this->assertSame('menunggu', $own->fresh()->status);

        $other = PayrollAdjustment::create([
            'payroll_period_id' => $period->id,
            'employee_id' => $pegawai->employee_id,
            'type' => 'potongan',
            'amount' => 50000,
            'reason' => 'Uji persetujuan',
            'status' => 'menunggu',
            'requested_by' => $admin->id,
        ]);

        $this->actingAs($keuangan)
            ->post(route('payroll.adjustments.approve', $other))
            ->assertRedirect();
        $this->assertSame('disetujui', $other->fresh()->status);
        $this->assertSame($keuangan->id, $other->fresh()->approved_by);

        $lockedPeriod = $this->period('2026-12', 'dikunci');
        $locked = PayrollAdjustment::create([
            'payroll_period_id' => $lockedPeriod->id,
            'employee_id' => $pegawai->employee_id,
            'type' => 'penghasilan',
            'amount' => 75000,
            'reason' => 'Uji periode terkunci',
            'status' => 'menunggu',
            'requested_by' => $admin->id,
        ]);

        $this->actingAs($keuangan)
            ->post(route('payroll.adjustments.approve', $locked))
            ->assertSessionHasErrors('adjustment');
        $this->assertSame('menunggu', $locked->fresh()->status);
    }

    public function test_periode_thr_dapat_dibuat_pada_bulan_yang_sama(): void
    {
        $keuangan = $this->user('keuangan.demo');

        $this->actingAs($keuangan)->post(route('payroll.store'), [
            'code' => '2026-11',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'period_type' => 'regular',
        ])->assertRedirect();

        $this->actingAs($keuangan)->post(route('payroll.store'), [
            'code' => '2026-11-THR',
            'start_date' => '2026-11-01',
            'end_date' => '2026-11-30',
            'period_type' => 'thr',
        ])->assertRedirect();

        $this->assertDatabaseHas('payroll_periods', ['code' => '2026-11-THR', 'period_type' => 'thr']);
    }

    public function test_lampiran_reimbursement_hanya_dapat_diakses_pihak_berwenang(): void
    {
        Storage::fake('local');

        $pegawai = $this->user('pegawai.demo');

        $this->actingAs($pegawai)->post(route('finance.reimbursement.store'), [
            'title' => 'Pembelian ATK',
            'amount' => 50000,
            'expense_date' => '2026-12-20',
            'attachment' => UploadedFile::fake()->image('nota.png', 100, 100),
        ])->assertRedirect(route('finance.index'));

        $reimbursement = Reimbursement::firstOrFail();
        $this->assertNotNull($reimbursement->attachment_path);
        Storage::disk('local')->assertExists($reimbursement->attachment_path);

        $this->actingAs($pegawai)
            ->get(route('finance.reimbursement.attachment', $reimbursement))
            ->assertOk();

        $other = $this->userWithPermissions([], ['employee_id' => $this->makeEmployee()->id]);
        $this->actingAs($other)
            ->get(route('finance.reimbursement.attachment', $reimbursement))
            ->assertForbidden();
    }

    public function test_halaman_keamanan_dua_faktor_dapat_dibuka(): void
    {
        $pegawai = $this->user('pegawai.demo');

        $this->actingAs($pegawai)
            ->get(route('two-factor.show'))
            ->assertOk()
            ->assertSee('Verifikasi Dua Faktor');
    }
}
