<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use PragmaRX\Google2FA\Google2FA as CoreGoogle2FA;
use Tests\TestCase;

class TwoFactorTest extends TestCase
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

    public function test_pengguna_dapat_mengaktifkan_2fa_dengan_kode_otp(): void
    {
        $user = $this->user('pegawai.demo');

        $this->actingAs($user)->get(route('two-factor.show'))->assertOk();
        $secret = session('two_factor_pending_secret');
        $this->assertNotEmpty($secret);

        $code = app(CoreGoogle2FA::class)->getCurrentOtp($secret);

        $response = $this->actingAs($user)->post(route('two-factor.confirm'), ['code' => $code]);

        $response->assertRedirect(route('two-factor.show'));
        $user->refresh();
        $this->assertTrue($user->google2fa_enabled);
        $this->assertSame($secret, $user->google2fa_secret);
    }

    public function test_kode_otp_salah_ditolak(): void
    {
        $user = $this->user('pegawai.demo');

        $this->actingAs($user)->get(route('two-factor.show'));
        $this->actingAs($user)
            ->post(route('two-factor.confirm'), ['code' => '000000'])
            ->assertSessionHasErrors('code');

        $this->assertFalse($user->fresh()->google2fa_enabled);
    }

    public function test_login_meminta_kode_otp_saat_2fa_aktif(): void
    {
        $user = $this->user('pegawai.demo');
        $secret = app(CoreGoogle2FA::class)->generateSecretKey(16);
        $user->forceFill(['google2fa_secret' => $secret, 'google2fa_enabled' => true])->save();

        $response = $this->post(route('login.attempt'), [
            'username' => $user->username,
            'password' => 'Demo#2026',
        ]);
        $response->assertRedirect(route('login'));
        $response->assertSessionHas('show_2fa', true);
        $this->assertGuest();

        $code = app(CoreGoogle2FA::class)->getCurrentOtp($secret);
        $response = $this->post(route('login.attempt'), [
            'one_time_password' => $code,
        ]);
        $response->assertRedirect(route('dashboard'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_pengguna_dapat_menonaktifkan_2fa_dengan_kata_sandi(): void
    {
        $user = $this->user('pegawai.demo');
        $user->forceFill([
            'google2fa_secret' => app(CoreGoogle2FA::class)->generateSecretKey(16),
            'google2fa_enabled' => true,
        ])->save();

        $this->actingAs($user)
            ->post(route('two-factor.disable'), ['password' => 'salah'])
            ->assertSessionHasErrors('password');
        $this->assertTrue($user->fresh()->google2fa_enabled);

        $this->actingAs($user)
            ->post(route('two-factor.disable'), ['password' => 'Demo#2026'])
            ->assertRedirect(route('two-factor.show'));

        $user->refresh();
        $this->assertFalse($user->google2fa_enabled);
        $this->assertNull($user->google2fa_secret);
    }

    public function test_administrator_dapat_mereset_2fa_pengguna(): void
    {
        $admin = $this->user('admin');
        $target = $this->user('pegawai.demo');
        $target->forceFill([
            'google2fa_secret' => app(CoreGoogle2FA::class)->generateSecretKey(16),
            'google2fa_enabled' => true,
        ])->save();

        $this->actingAs($admin)
            ->post(route('users.reset-2fa', $target))
            ->assertRedirect(route('users.index'));

        $target->refresh();
        $this->assertFalse($target->google2fa_enabled);
        $this->assertNull($target->google2fa_secret);
    }
}
