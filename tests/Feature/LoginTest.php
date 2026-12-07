<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use RefreshDatabase;

    public function test_login_page_generates_captcha_with_sum_between_zero_and_ten(): void
    {
        for ($i = 0; $i < 10; $i++) {
            $response = $this->get(route('auth.login'));
            $response->assertOk();
            $response->assertSee('RUANG UNTUK BERTUMBUH');
            $response->assertSee('Tumbuh dan berkarya');
            $response->assertSee('Sedang masuk...');

            $a = session('login_captcha_a');
            $b = session('login_captcha_b');
            $answer = session('login_captcha_answer');

            $this->assertGreaterThanOrEqual(0, $a);
            $this->assertGreaterThanOrEqual(0, $b);
            $this->assertSame($a + $b, $answer);
            $this->assertLessThanOrEqual(10, $answer);

            $this->flushSession();
        }
    }

    public function test_captcha_refresh_endpoint_updates_session_without_exposing_answer(): void
    {
        $response = $this->getJson(route('auth.captcha.refresh'));
        $response->assertOk()
            ->assertJsonStructure(['question'])
            ->assertJsonMissingPath('answer');

        $answer = session('login_captcha_answer');
        $this->assertIsInt($answer);
        $this->assertGreaterThanOrEqual(0, $answer);
        $this->assertLessThanOrEqual(10, $answer);
    }

    public function test_login_requires_email_password_and_captcha(): void
    {
        $this->get(route('auth.login'));

        $response = $this->from(route('auth.login'))
            ->post(route('auth.adlogin'), [
                'email' => '',
                'password' => '',
                'captcha' => '',
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors([
            'email' => 'Email wajib diisi.',
            'password' => 'Kata sandi wajib diisi.',
            'captcha' => 'Jawaban CAPTCHA wajib diisi.',
        ]);
    }

    public function test_login_rejects_invalid_email_format(): void
    {
        $this->get(route('auth.login'));

        $response = $this->from(route('auth.login'))
            ->post(route('auth.adlogin'), [
                'email' => 'bukan-email',
                'password' => 'rahasia123',
                'captcha' => (string) session('login_captcha_answer'),
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors([
            'email' => 'Format email tidak valid.',
        ]);
    }

    public function test_login_rejects_wrong_captcha_and_greater_than_ten(): void
    {
        $this->get(route('auth.login'));
        $wrongAnswer = ((int) session('login_captcha_answer') + 1) % 10;

        $response = $this->from(route('auth.login'))
            ->post(route('auth.adlogin'), [
                'email' => 'user@rise.test',
                'password' => 'secret123',
                'captcha' => (string) $wrongAnswer,
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors([
            'captcha' => 'Jawaban CAPTCHA tidak tepat. Silakan coba lagi.',
        ]);

        // Answer > 10 must also fail
        $overTenResponse = $this->from(route('auth.login'))
            ->post(route('auth.adlogin'), [
                'email' => 'user@rise.test',
                'password' => 'secret123',
                'captcha' => '11',
            ]);

        $overTenResponse->assertRedirect(route('auth.login'));
        $overTenResponse->assertSessionHasErrors([
            'captcha' => 'Jawaban CAPTCHA tidak tepat. Silakan coba lagi.',
        ]);
    }

    public function test_login_reports_email_not_found(): void
    {
        $this->get(route('auth.login'));

        $response = $this->from(route('auth.login'))
            ->post(route('auth.adlogin'), [
                'email' => 'tidakada@rise.test',
                'password' => 'secret123',
                'captcha' => (string) session('login_captcha_answer'),
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors([
            'email' => 'Email tidak ditemukan atau tidak sesuai.',
        ]);
        $this->assertGuest();
    }

    public function test_login_reports_wrong_password(): void
    {
        $user = User::create([
            'nama' => 'Anggota RISE',
            'email' => 'anggota@rise.test',
            'password' => Hash::make('benar123'),
        ]);

        $this->get(route('auth.login'));

        $response = $this->from(route('auth.login'))
            ->post(route('auth.adlogin'), [
                'email' => $user->email,
                'password' => 'salah999',
                'captcha' => (string) session('login_captcha_answer'),
            ]);

        $response->assertRedirect(route('auth.login'));
        $response->assertSessionHasErrors([
            'password' => 'Kata sandi yang kamu masukkan salah.',
        ]);
        $this->assertGuest();
    }

    public function test_regular_user_redirects_to_home_after_successful_login(): void
    {
        $user = User::create([
            'nama' => 'Anggota RISE',
            'email' => 'member@rise.test',
            'password' => Hash::make('member123'),
        ]);

        $this->get(route('auth.login'));

        $response = $this->post(route('auth.adlogin'), [
            'email' => $user->email,
            'password' => 'member123',
            'captcha' => (string) session('login_captcha_answer'),
        ]);

        $response->assertRedirect(route('home.welcome'));
        $this->assertAuthenticatedAs($user);
    }

    public function test_admin_user_redirects_to_dashboard_after_successful_login(): void
    {
        $admin = User::create([
            'nama' => 'Admin RISE',
            'email' => 'admin@rise.test',
            'password' => Hash::make('admin123'),
        ]);
        $admin->role = 'admin';
        $admin->save();

        $this->get(route('auth.login'));

        $response = $this->post(route('auth.adlogin'), [
            'email' => $admin->email,
            'password' => 'admin123',
            'captcha' => (string) session('login_captcha_answer'),
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
