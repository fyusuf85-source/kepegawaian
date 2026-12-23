<?php

namespace Tests\Feature;

use App\Models\AttendanceException;
use App\Models\LeaveBalance;
use App\Models\LeaveType;
use App\Models\OrgUnit;
use Database\Seeders\LeaveTypeSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthorizationScopeTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array{0: OrgUnit, 1: OrgUnit, 2: OrgUnit}
     */
    private function scopeUnits(): array
    {
        $root = OrgUnit::create(['code' => 'SC-ROOT', 'name' => 'Root Scope', 'type' => 'yayasan', 'level' => 1]);
        $child = OrgUnit::create(['code' => 'SC-CHILD', 'name' => 'Anak Scope', 'type' => 'bagian', 'level' => 2, 'parent_id' => $root->id]);
        $other = OrgUnit::create(['code' => 'SC-OTHER', 'name' => 'Lain Scope', 'type' => 'bagian', 'level' => 2]);

        return [$root, $child, $other];
    }

    public function test_kepala_unit_tidak_dapat_mengubah_atau_menghapus_pegawai_di_luar_unit(): void
    {
        [$root, $child, $other] = $this->scopeUnits();

        $inside = $this->makeEmployee([
            'nip' => 'SC-PEG-DALAM',
            'full_name' => 'Pegawai Scope Dalam',
            'org_unit_id' => $child->id,
        ]);
        $outside = $this->makeEmployee([
            'nip' => 'SC-PEG-LUAR',
            'full_name' => 'Pegawai Scope Luar',
            'org_unit_id' => $other->id,
        ]);

        $kepala = $this->userWithPermissions(
            ['employee.view.unit', 'employee.update', 'employee.delete'],
            [],
            $root->id
        );

        $this->actingAs($kepala)
            ->put(route('employees.update', $outside), ['full_name' => 'Nama Diubah'])
            ->assertForbidden();

        $this->actingAs($kepala)
            ->delete(route('employees.destroy', $outside))
            ->assertForbidden();

        $this->assertDatabaseHas('employees', [
            'id' => $outside->id,
            'full_name' => 'Pegawai Scope Luar',
        ]);

        $this->actingAs($kepala)
            ->get(route('employees.edit', $inside))
            ->assertOk();
    }

    public function test_pengelola_dispensasi_hanya_dapat_memproses_dispensasi_unitnya(): void
    {
        [$root, $child, $other] = $this->scopeUnits();

        $inside = $this->makeEmployee([
            'nip' => 'SC-DISP-DALAM',
            'full_name' => 'Pegawai Dispensasi Dalam',
            'org_unit_id' => $child->id,
        ]);
        $outside = $this->makeEmployee([
            'nip' => 'SC-DISP-LUAR',
            'full_name' => 'Pegawai Dispensasi Luar',
            'org_unit_id' => $other->id,
        ]);

        $manager = $this->userWithPermissions(
            ['attendance.exception.manage', 'employee.view.unit'],
            [],
            $root->id
        );

        $exceptionOutside = AttendanceException::create([
            'employee_id' => $outside->id,
            'work_date' => '2026-03-02',
            'type' => 'darurat',
            'reason' => 'Dispensasi pegawai luar unit untuk uji coba.',
            'status' => 'menunggu',
        ]);

        $this->actingAs($manager)
            ->post(route('exceptions.approve', $exceptionOutside))
            ->assertForbidden();

        $this->actingAs($manager)
            ->post(route('exceptions.reject', $exceptionOutside), ['reason' => 'Di luar cakupan unit'])
            ->assertForbidden();

        $this->assertDatabaseHas('attendance_exceptions', [
            'id' => $exceptionOutside->id,
            'status' => 'menunggu',
        ]);

        $exceptionInside = AttendanceException::create([
            'employee_id' => $inside->id,
            'work_date' => '2026-03-02',
            'type' => 'darurat',
            'reason' => 'Dispensasi pegawai dalam unit untuk uji coba.',
            'status' => 'menunggu',
        ]);

        $this->actingAs($manager)
            ->post(route('exceptions.reject', $exceptionInside), ['reason' => 'Ditolak untuk pengujian'])
            ->assertRedirect();

        $this->assertDatabaseHas('attendance_exceptions', [
            'id' => $exceptionInside->id,
            'status' => 'ditolak',
        ]);
    }

    public function test_halaman_pembinaan_butuh_permission_coaching_view(): void
    {
        $tanpaAkses = $this->userWithPermissions(['dashboard.pegawai']);

        $this->actingAs($tanpaAkses)
            ->get(route('coaching.index'))
            ->assertForbidden();

        $self = $this->userWithPermissions(['coaching.view.self']);

        $this->actingAs($self)
            ->get(route('coaching.index'))
            ->assertOk();
    }

    public function test_kelola_saldo_cuti_dibatasi_cakupan_pegawai(): void
    {
        [$root, $child, $other] = $this->scopeUnits();

        $inside = $this->makeEmployee([
            'nip' => 'SC-CUTI-DALAM',
            'full_name' => 'Saldo Pegawai Dalam',
            'org_unit_id' => $child->id,
        ]);
        $outside = $this->makeEmployee([
            'nip' => 'SC-CUTI-LUAR',
            'full_name' => 'Saldo Pegawai Luar',
            'org_unit_id' => $other->id,
        ]);

        $this->seed(LeaveTypeSeeder::class);
        $type = LeaveType::where('code', 'cuti_tahunan')->firstOrFail();

        LeaveBalance::create([
            'employee_id' => $outside->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
            'entitlement_days' => 12,
            'used_days' => 0,
            'adjustment_days' => 0,
        ]);

        $manager = $this->userWithPermissions(
            ['leave.balance.manage', 'employee.view.unit'],
            [],
            $root->id
        );

        $this->actingAs($manager)
            ->get(route('leave.balances.index', ['year' => 2026]))
            ->assertOk()
            ->assertSee('Saldo Pegawai Dalam')
            ->assertDontSee('Saldo Pegawai Luar');

        $this->actingAs($manager)
            ->post(route('leave.balances.store'), [
                'employee_id' => $outside->id,
                'leave_type_id' => $type->id,
                'year' => 2026,
                'entitlement_days' => 14,
            ])
            ->assertForbidden();

        $this->actingAs($manager)
            ->post(route('leave.balances.store'), [
                'employee_id' => $inside->id,
                'leave_type_id' => $type->id,
                'year' => 2026,
                'entitlement_days' => 12,
            ])
            ->assertRedirect();

        $this->assertDatabaseHas('leave_balances', [
            'employee_id' => $inside->id,
            'leave_type_id' => $type->id,
            'year' => 2026,
            'entitlement_days' => 12,
        ]);
    }
}
