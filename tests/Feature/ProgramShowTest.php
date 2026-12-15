<?php

namespace Tests\Feature;

use App\Http\Controllers\ProgramController;
use App\Models\Program;
use App\Models\User;
use App\Services\ProgramPaymentService;
use Illuminate\Http\Request;
use Tests\TestCase;

class ProgramShowTest extends TestCase
{
    public function test_guest_view_shows_login_cta_editorial_header_and_no_manual_upload(): void
    {
        $program = new Program([
            'id' => 1,
            'title' => 'Community Workshop',
            'slug' => 'community-workshop',
            'category' => 'Workshop',
            'price' => 25000,
            'original_price' => 50000,
            'description' => 'Learn, share, and grow together.',
            'content' => 'Program pelatihan rutin mahasiswa.',
        ]);

        $service = new ProgramPaymentService();
        $html = view('programs.show', [
            'program' => $program,
            'relatedPrograms' => collect(),
            'registrationStatus' => $service->resolveRegistrationStatus($program, null),
            'paymentSummary' => $service->buildPaymentSummary($program),
            'quotaSummary' => $program->quotaSummary(),
            'benefits' => $program->benefitsList(),
        ])->render();

        $this->assertStringContainsString('Community Workshop', $html);
        $this->assertStringContainsString('Pendaftaran Kegiatan', $html);
        $this->assertStringContainsString('Rp 25.000', $html);
        $this->assertStringContainsString('Masuk untuk Mendaftar', $html);
        $this->assertStringContainsString(route('auth.login'), $html);
        $this->assertStringContainsString('Deskripsi', $html);
        $this->assertStringNotContainsString('Bayar Sekarang', $html);
        $this->assertStringNotContainsString('type="file"', $html);
        $this->assertStringNotContainsString('Unggah Bukti', $html);
        $this->assertStringNotContainsString('tab-benefit', $html);
    }

    public function test_authenticated_paid_program_shows_payment_summary_and_placeholder_checkout(): void
    {
        $user = new User([
            'nama' => 'Mahasiswa Uji',
            'email' => 'mahasiswa@example.com',
            'role' => 'guest',
        ]);

        $program = new Program([
            'id' => 2,
            'title' => 'Creative Hub',
            'slug' => 'creative-hub',
            'category' => 'Creative',
            'price' => 35000,
            'description' => 'Explore your creativity.',
            'content' => 'Ruang kolaborasi kreatif.',
        ]);
        $program->setAttribute('benefits', ['Akses materi presentasi', 'E-sertifikat resmi']);
        $program->setAttribute('quota', 50);
        $program->setAttribute('registered_count', 20);
        $program->setAttribute('mode', 'OFFLINE');
        $program->setAttribute('location', 'Aula UBSI');

        $service = new ProgramPaymentService();
        $status = $service->resolveRegistrationStatus($program, $user);
        $summary = $service->buildPaymentSummary($program);

        $this->assertSame(ProgramPaymentService::STATUS_UNREGISTERED, $status);
        $this->assertSame(35000, $summary['total_amount']);

        $html = view('programs.show', [
            'program' => $program,
            'relatedPrograms' => collect(),
            'registrationStatus' => $status,
            'paymentSummary' => $summary,
            'quotaSummary' => $program->quotaSummary(),
            'benefits' => $program->benefitsList(),
        ])->render();

        $this->assertStringContainsString('Ringkasan Pembayaran', $html);
        $this->assertStringContainsString('Total Pembayaran', $html);
        $this->assertStringContainsString('Rp 35.000', $html);
        $this->assertStringContainsString('Bayar Sekarang', $html);
        $this->assertStringContainsString('20 / 50', $html);
        $this->assertStringContainsString('30 kursi', $html);
        $this->assertStringContainsString('OFFLINE', $html);
        $this->assertStringContainsString('Aula UBSI', $html);
        $this->assertStringContainsString('tab-benefit', $html);
        $this->assertStringNotContainsString('Masuk untuk Mendaftar', $html);
        $this->assertStringNotContainsString('type="file"', $html);

        $request = Request::create('/programs/creative-hub/checkout', 'POST');
        $request->setUserResolver(fn () => $user);

        $controller = new ProgramController($service);
        $redirect = $controller->checkout($request, $program);

        $this->assertSame(route('programs.show', $program->slug), $redirect->getTargetUrl());
        $this->assertSame(
            'Pembayaran online akan tersedia setelah integrasi payment gateway selesai.',
            $redirect->getSession()->get('payment_info')
        );
    }

    public function test_authenticated_free_program_hides_payment_process(): void
    {
        $user = new User([
            'nama' => 'Mahasiswa Gratis',
            'email' => 'gratis@example.com',
            'role' => 'guest',
        ]);

        $program = new Program([
            'id' => 3,
            'title' => 'Social Action',
            'slug' => 'social-action',
            'category' => 'Social',
            'price' => 0,
            'description' => 'Create a positive impact.',
        ]);

        $service = new ProgramPaymentService();
        $status = $service->resolveRegistrationStatus($program, $user);

        $this->assertSame(ProgramPaymentService::STATUS_FREE, $status);

        $html = view('programs.show', [
            'program' => $program,
            'relatedPrograms' => collect(),
            'registrationStatus' => $status,
            'paymentSummary' => $service->buildPaymentSummary($program),
            'quotaSummary' => $program->quotaSummary(),
            'benefits' => $program->benefitsList(),
        ])->render();

        $this->assertStringContainsString('GRATIS', $html);
        $this->assertStringContainsString('Daftar Gratis', $html);
        $this->assertStringNotContainsString('Ringkasan Pembayaran', $html);
        $this->assertStringNotContainsString('Bayar Sekarang', $html);
    }

    public function test_paid_and_pending_and_full_states_render_expected_controls(): void
    {
        $program = new Program([
            'id' => 4,
            'title' => 'Seminar RISE',
            'slug' => 'seminar-rise',
            'category' => 'Seminar',
            'price' => 40000,
            'description' => 'Seminar mahasiswa.',
        ]);

        $service = new ProgramPaymentService();

        $pendingHtml = view('programs.show', [
            'program' => $program,
            'relatedPrograms' => collect(),
            'registrationStatus' => ProgramPaymentService::STATUS_PENDING,
            'paymentSummary' => $service->buildPaymentSummary($program),
            'quotaSummary' => $program->quotaSummary(),
            'benefits' => [],
        ])->render();

        $this->assertStringContainsString('Lanjutkan Pembayaran', $pendingHtml);
        $this->assertStringNotContainsString('Bayar Sekarang', $pendingHtml);

        $paidHtml = view('programs.show', [
            'program' => $program,
            'relatedPrograms' => collect(),
            'registrationStatus' => ProgramPaymentService::STATUS_PAID,
            'paymentSummary' => $service->buildPaymentSummary($program),
            'quotaSummary' => $program->quotaSummary(),
            'benefits' => [],
        ])->render();

        $this->assertStringContainsString('Akses Program', $paidHtml);
        $this->assertStringNotContainsString('Bayar Sekarang', $paidHtml);

        $fullHtml = view('programs.show', [
            'program' => $program,
            'relatedPrograms' => collect(),
            'registrationStatus' => ProgramPaymentService::STATUS_FULL,
            'paymentSummary' => $service->buildPaymentSummary($program),
            'quotaSummary' => ['has_quota' => true, 'total' => 20, 'registered' => 20, 'remaining' => 0, 'percent' => 100],
            'benefits' => [],
        ])->render();

        $this->assertStringContainsString('Kuota Penuh', $fullHtml);
        $this->assertStringNotContainsString('Bayar Sekarang', $fullHtml);
    }
}
