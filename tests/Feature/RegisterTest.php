<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_contains_login_and_register_panels(): void
    {
        $response = $this->get(route('auth.login'));

        $response->assertOk();
        $response->assertSee('data-auth-panel="login"', false);
        $response->assertSee('data-auth-panel="register"', false);
        $response->assertSee('Minimal 8 karakter');
        $response->assertSee('Huruf besar (A–Z)');
        $response->assertSee('Huruf kecil (a–z)');
        $response->assertSee('Angka (0–9)');
        $response->assertSee('Karakter khusus (@, #, !, dll.)');
    }

    public function test_registration_succeeds_hashes_password_and_logs_user_in(): void
    {
        $response = $this->post(route('auth.register'), [
            'nama' => 'Siti Aisyah',
            'email' => 'siti@rise.test',
            'no_hp' => '081234567890',
            'password' => 'Rahasia!123',
        ]);

        $response->assertRedirect(route('home.welcome'));
        $response->assertSessionHas('success', 'Pendaftaran berhasil. Selamat datang di RISE Community.');

        $user = User::where('email', 'siti@rise.test')->first();
        $this->assertNotNull($user);
        $this->assertSame('Siti Aisyah', $user->nama);
        $this->assertSame('081234567890', $user->no_hp);
        $this->assertSame('user', $user->role);
        $this->assertTrue(Hash::check('Rahasia!123', $user->password));
        $this->assertAuthenticatedAs($user);
    }

    public function test_registration_rejects_whitespace_only_name(): void
    {
        $response = $this->from(route('auth.login'))
            ->post(route('auth.register'), [
                'nama' => '     ',
                'email' => 'valid@rise.test',
                'no_hp' => '081234567890',
                'password' => 'Rahasia!123',
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHas('auth_mode', 'register');
        $response->assertSessionHasErrors(['nama']);
        $this->assertGuest();
    }

    public function test_registration_rejects_duplicate_email_and_non_numeric_phone(): void
    {
        User::create([
            'nama' => 'Existing User',
            'email' => 'ada@rise.test',
            'no_hp' => '081111111111',
            'password' => Hash::make('Rahasia!123'),
            'role' => 'user',
        ]);

        $response = $this->from(route('auth.login'))
            ->post(route('auth.register'), [
                'nama' => 'Budi Santoso',
                'email' => 'ada@rise.test',
                'no_hp' => '0812abc67890',
                'password' => 'Rahasia!123',
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHas('auth_mode', 'register');
        $response->assertSessionHasErrors(['email', 'no_hp']);
        $this->assertFalse(session()->hasOldInput('password'));
        $this->assertSame('Budi Santoso', session()->getOldInput('nama'));
        $this->assertGuest();
    }

    public function test_registration_rejects_weak_password(): void
    {
        $response = $this->from(route('auth.login'))
            ->post(route('auth.register'), [
                'nama' => 'Budi Santoso',
                'email' => 'budi@rise.test',
                'no_hp' => '081234567890',
                'password' => 'lemah123',
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHas('auth_mode', 'register');
        $response->assertSessionHasErrors(['password']);
        $this->assertFalse(session()->hasOldInput('password'));
        $this->assertGuest();
    }
}
