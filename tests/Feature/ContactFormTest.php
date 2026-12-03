<?php

namespace Tests\Feature;

use App\Mail\ContactMessageMail;
use Illuminate\Support\Facades\Mail;
use Tests\TestCase;

class ContactFormTest extends TestCase
{
    public function test_contact_page_renders_with_expected_sections(): void
    {
        $response = $this->get(route('contact.index'));

        $response->assertStatus(200);
        $response->assertSee('KONTAK');
        $response->assertSee('Hubungi Kami');
        $response->assertSee('risecom851@gmail.com');
        $response->assertSee('Media Sosial');
        $response->assertSee('Kirim Pesan');
        $response->assertSee('Tentang Komunitas');
        $response->assertSee('Universitas Bina Sarana Informatika (UBSI)');
        $response->assertSee('Pertanyaan Umum');
        $response->assertDontSee('Pelajari Lebih Lanjut');
        $response->assertDontSee('Bergabung Sekarang');
    }

    public function test_contact_form_validates_required_inputs_without_sending_email(): void
    {
        Mail::fake();

        $response = $this->from(route('contact.index'))
            ->post(route('contact.send'), [
                'name' => '',
                'email' => 'bukan-email',
                'subject' => 'ab',
                'message' => 'pendek',
            ]);

        $response->assertRedirect(route('contact.index'));
        $response->assertSessionHasErrors(['name', 'email', 'subject', 'message']);
        Mail::assertNothingSent();
    }

    public function test_contact_form_sends_email_with_reply_to_on_valid_submission(): void
    {
        Mail::fake();

        $payload = [
            'name' => 'Budi Santoso',
            'email' => 'budi@example.com',
            'subject' => 'Kolaborasi Seminar Kampus',
            'message' => 'Halo tim Rise Community, kami ingin mengajak kolaborasi seminar di kampus.',
            'website' => '',
        ];

        $response = $this->from(route('contact.index'))
            ->post(route('contact.send'), $payload);

        $response->assertRedirect(route('contact.index'));
        $response->assertSessionHas('contact_success');
        $response->assertSessionHasNoErrors();

        Mail::assertSent(ContactMessageMail::class, function (ContactMessageMail $mail) use ($payload) {
            return $mail->hasTo('risecom851@gmail.com')
                && $mail->hasReplyTo($payload['email'], $payload['name'])
                && $mail->subjectLine === $payload['subject']
                && $mail->messageBody === $payload['message'];
        });
    }

    public function test_contact_form_handles_mail_transport_failure_gracefully_and_preserves_input(): void
    {
        Mail::shouldReceive('to')
            ->once()
            ->with('risecom851@gmail.com')
            ->andThrow(new \RuntimeException('Simulated SMTP connection refused'));

        $payload = [
            'name' => 'Siti Aminah',
            'email' => 'siti@example.com',
            'subject' => 'Pertanyaan Keanggotaan',
            'message' => 'Halo, saya mahasiswa baru UBSI dan ingin bertanya tentang jadwal open recruitment.',
            'website' => '',
        ];

        $response = $this->from(route('contact.index'))
            ->post(route('contact.send'), $payload);

        $response->assertRedirect(route('contact.index'));
        $response->assertSessionHas('contact_error');
        $response->assertSessionMissing('contact_success');
        $this->assertSame('Siti Aminah', session()->getOldInput('name'));
        $this->assertSame('siti@example.com', session()->getOldInput('email'));
        $this->assertSame('Pertanyaan Keanggotaan', session()->getOldInput('subject'));
        $this->assertStringNotContainsString('Simulated SMTP', (string) session('contact_error'));
    }

    public function test_contact_form_blocks_honeypot_spam_submissions(): void
    {
        Mail::fake();

        $response = $this->from(route('contact.index'))
            ->post(route('contact.send'), [
                'name' => 'Bot Spam',
                'email' => 'bot@example.com',
                'subject' => 'Promo',
                'message' => 'Ini adalah pesan spam otomatis dari bot.',
                'website' => 'https://spam.example.com',
            ]);

        $response->assertRedirect(route('contact.index'));
        $response->assertSessionHasErrors(['website']);
        Mail::assertNothingSent();
    }
}
