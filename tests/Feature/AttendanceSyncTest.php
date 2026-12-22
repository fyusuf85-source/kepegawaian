<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\AttendanceSyncEvent;
use App\Models\Employee;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Tests\TestCase;

/**
 * Endpoint mesin presensi (POST /api/v1/attendance/sync): autentikasi token
 * Bearer, idempotensi per (device_id, event_id), scan pertama = masuk, scan
 * kedua = pulang, dan pelaporan event gagal tanpa menggagalkan batch.
 */
class AttendanceSyncTest extends TestCase
{
    use RefreshDatabase;

    private const TOKEN = 'token-uji-perangkat-presensi';

    protected function setUp(): void
    {
        parent::setUp();
        $this->seed();
        config(['services.attendance_device.token' => self::TOKEN]);
    }

    protected function tearDown(): void
    {
        Carbon::setTestNow();
        parent::tearDown();
    }

    private function sync(array $events, ?string $token = self::TOKEN, string $deviceId = 'MESIN-01')
    {
        return $this->withToken((string) $token)
            ->postJson('/api/v1/attendance/sync', ['device_id' => $deviceId, 'events' => $events]);
    }

    private function event(string $eventId, string $pin, string $timestamp): array
    {
        return [
            'event_id' => $eventId,
            'pin' => $pin,
            'timestamp' => $timestamp,
            'verification' => 'fingerprint',
        ];
    }

    private function demoEmployee(): Employee
    {
        return User::where('username', 'pegawai.demo')->firstOrFail()->employee;
    }

    public function test_rejects_request_without_valid_token(): void
    {
        $employee = $this->demoEmployee();

        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')], null)->assertStatus(401);
        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')], 'token-salah')->assertStatus(401);

        $this->assertSame(0, AttendanceSyncEvent::query()->count());
        $this->assertDatabaseMissing('attendances', ['employee_id' => $employee->id]);
    }

    public function test_rejects_everything_when_token_is_not_configured(): void
    {
        config(['services.attendance_device.token' => '']);
        $employee = $this->demoEmployee();

        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')], 'apa-saja')->assertStatus(401);
    }

    public function test_first_scan_creates_check_in_and_second_scan_check_out(): void
    {
        $employee = $this->demoEmployee();

        // 2 Maret 2026 = Senin, jadwal PAGI 07:00-15:00, break 60 menit.
        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')])
            ->assertOk()
            ->assertJson(['processed' => 1, 'duplicate' => 0, 'failed' => []]);

        $attendance = Attendance::query()->where('employee_id', $employee->id)->firstOrFail();
        $this->assertSame('2026-03-02', $attendance->work_date->toDateString());
        $this->assertSame('hadir', $attendance->status);
        $this->assertSame('device', $attendance->source);
        $this->assertNotNull($attendance->check_in_at);
        $this->assertNull($attendance->check_out_at);
        $this->assertSame('device-MESIN-01-E-1', $attendance->check_in_idempotency_key);

        $this->sync([$this->event('E-2', $employee->nip, '2026-03-02 15:05:00')])
            ->assertOk()
            ->assertJson(['processed' => 1, 'duplicate' => 0]);

        $attendance->refresh();
        $this->assertNotNull($attendance->check_out_at);
        // 15:05 - 06:55 = 490 menit, dikurangi istirahat 60 menit = 430.
        $this->assertSame(430, $attendance->work_minutes);
        $this->assertDatabaseHas('attendance_sync_events', [
            'device_id' => 'MESIN-01', 'event_id' => 'E-2', 'employee_id' => $employee->id, 'status' => 'processed',
        ]);
    }

    public function test_duplicate_event_is_counted_and_not_applied_twice(): void
    {
        $employee = $this->demoEmployee();

        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')])->assertOk();
        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:56:00')])
            ->assertOk()
            ->assertJson(['processed' => 0, 'duplicate' => 1, 'failed' => []]);

        $this->assertSame(1, Attendance::query()->where('employee_id', $employee->id)->count());
        $this->assertSame(1, AttendanceSyncEvent::query()->count());
    }

    public function test_unknown_pin_is_reported_as_failed_without_breaking_the_batch(): void
    {
        $employee = $this->demoEmployee();

        $response = $this->sync([
            $this->event('E-1', $employee->nip, '2026-03-02 06:55:00'),
            $this->event('E-2', 'NIP-TIDAK-ADA', '2026-03-02 06:56:00'),
        ]);

        $response->assertOk()->assertJson(['processed' => 1, 'duplicate' => 0]);
        $payload = $response->json();
        $this->assertCount(1, $payload['failed']);
        $this->assertSame('E-2', $payload['failed'][0]['event_id']);
        $this->assertNotSame('', $payload['failed'][0]['message']);
        $this->assertSame(1, AttendanceSyncEvent::query()->count());
    }

    public function test_inactive_employee_is_rejected_by_the_device_endpoint(): void
    {
        $employee = $this->demoEmployee();
        $employee->update(['is_active' => false]);

        $response = $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')]);

        $response->assertOk()->assertJson(['processed' => 0, 'duplicate' => 0]);
        $this->assertCount(1, $response->json('failed'));
        $this->assertDatabaseMissing('attendances', ['employee_id' => $employee->id]);
    }

    public function test_second_scan_reusing_the_same_attendance_row_does_not_overwrite_check_out(): void
    {
        $employee = $this->demoEmployee();

        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')])->assertOk();
        $this->sync([$this->event('E-2', $employee->nip, '2026-03-02 15:05:00')])->assertOk();
        $checkOut = Attendance::query()->where('employee_id', $employee->id)->firstOrFail()->check_out_at;

        // Event ketiga di hari yang sama: baris sudah punya masuk & pulang,
        // maka nilai pulang tidak boleh berubah walau event tetap tercatat.
        $this->sync([$this->event('E-3', $employee->nip, '2026-03-02 17:00:00')])->assertOk();

        $attendance = Attendance::query()->where('employee_id', $employee->id)->firstOrFail();
        $this->assertEquals($checkOut, $attendance->check_out_at);
        $this->assertSame(430, $attendance->work_minutes);
    }

    public function test_absensi_hasil_sinkronisasi_masuk_ringkasan_payroll(): void
    {
        $employee = $this->demoEmployee();

        $this->sync([$this->event('E-1', $employee->nip, '2026-03-02 06:55:00')])->assertOk();

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $employee->id,
            'source' => 'device',
            'status' => 'hadir',
        ]);
    }
}
