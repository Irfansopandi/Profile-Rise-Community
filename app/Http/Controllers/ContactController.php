<?php

namespace App\Http\Controllers;

use App\Http\Requests\ContactMessageRequest;
use App\Mail\ContactMessageMail;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class ContactController extends Controller
{
    public function index(): View
    {
        $closing = config('about.closing');

        return view('contact.index', compact('closing'));
    }

    public function send(ContactMessageRequest $request): RedirectResponse
    {
        $validated = $request->validated();
        $recipient = config('about.closing.email', 'risecom851@gmail.com');

        try {
            Mail::to($recipient)->send(new ContactMessageMail(
                senderName: $validated['name'],
                senderEmail: $validated['email'],
                subjectLine: $validated['subject'],
                messageBody: $validated['message'],
            ));

            return redirect()
                ->route('contact.index')
                ->with('contact_success', 'Terima kasih, pesan Anda telah berhasil dikirim kepada tim Rise Community.');
        } catch (\Throwable $e) {
            Log::error('Gagal mengirim email kontak Rise Community.', [
                'exception' => $e->getMessage(),
            ]);

            return back()
                ->withInput($request->except('website'))
                ->with('contact_error', 'Maaf, pesan gagal dikirim saat ini. Silakan coba beberapa saat lagi atau hubungi kami langsung melalui email resmi.');
        }
    }
}
