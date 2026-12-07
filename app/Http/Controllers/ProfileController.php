<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Member;
use App\Models\NewsPost;
use App\Models\Program;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

class ProfileController extends Controller
{
    private const VALID_TABS = ['profil', 'kegiatan', 'sertifikat', 'naskah', 'oprec', 'keamanan'];

    public function edit(Request $request): View
    {
        $user = $request->user();
        $activeTab = (string) $request->query('tab', 'profil');
        if (! in_array($activeTab, self::VALID_TABS, true)) {
            $activeTab = 'profil';
        }

        $memberRecord = filled($user->nama)
            ? Member::query()->where('nama', $user->nama)->first()
            : null;

        $myNews = filled($user->nama)
            ? NewsPost::query()->where('author_name', $user->nama)->latest()->get()
            : collect();

        $myOprec = (filled($user->no_hp) || filled($user->nama))
            ? Applicant::query()
                ->where(function ($query) use ($user) {
                    if (filled($user->no_hp)) {
                        $query->where('no_hp', $user->no_hp);
                    }
                    if (filled($user->nama)) {
                        $query->orWhere('name', $user->nama);
                    }
                })
                ->latest()
                ->get()
            : collect();

        $upcomingPrograms = Program::query()
            ->where('is_registration_open', true)
            ->orderBy('sort_order')
            ->latest()
            ->take(4)
            ->get();

        $stats = [
            'activities_count' => 0,
            'certificates_count' => 0,
            'news_count' => $myNews->count(),
            'medpart_count' => $myOprec->count(),
        ];

        return view('profile.edit', compact(
            'user',
            'activeTab',
            'memberRecord',
            'myNews',
            'myOprec',
            'upcomingPrograms',
            'stats'
        ));
    }

    public function update(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:120'],
            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                Rule::unique('users', 'email')->ignore($user->id),
            ],
            'no_hp' => ['nullable', 'string', 'regex:/^[0-9]{10,15}$/'],
            'bio' => ['nullable', 'string', 'max:500'],
            'photo' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
            'remove_photo' => ['nullable', 'boolean'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'email.required' => 'Alamat email wajib diisi.',
            'email.email' => 'Format alamat email tidak valid.',
            'email.unique' => 'Alamat email tersebut sudah digunakan.',
            'no_hp.regex' => 'Nomor WhatsApp harus berupa 10–15 digit angka.',
            'bio.max' => 'Biodata singkat maksimal 500 karakter.',
            'photo.image' => 'File foto profil harus berupa gambar.',
            'photo.mimes' => 'Format foto profil yang didukung: JPG, JPEG, PNG, atau WEBP.',
            'photo.max' => 'Ukuran foto profil maksimal 2 MB.',
        ]);

        if ($request->boolean('remove_photo') && filled($user->photo)) {
            Storage::disk('public')->delete($user->photo);
            $user->photo = null;
        }

        if ($request->hasFile('photo')) {
            if (filled($user->photo)) {
                Storage::disk('public')->delete($user->photo);
            }
            $user->photo = $request->file('photo')->store('profile-photos', 'public');
        }

        $user->nama = $validated['nama'];
        $user->email = $validated['email'];
        $user->no_hp = $validated['no_hp'] ?? null;
        $user->bio = $validated['bio'] ?? null;
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Perubahan profil berhasil disimpan.',
                'user' => $this->profilePayload($user),
            ]);
        }

        return redirect()
            ->route('profile.edit', ['tab' => 'profil'])
            ->with('status', 'Perubahan profil berhasil disimpan.');
    }

    public function destroyPhoto(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        if (filled($user->photo)) {
            Storage::disk('public')->delete($user->photo);
            $user->photo = null;
            $user->save();
        }

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Foto profil berhasil dihapus.',
                'user' => $this->profilePayload($user),
            ]);
        }

        return redirect()
            ->route('profile.edit', ['tab' => 'profil'])
            ->with('status', 'Foto profil berhasil dihapus.');
    }

    public function updatePassword(Request $request): RedirectResponse|\Illuminate\Http\JsonResponse
    {
        $user = $request->user();

        $validated = $request->validateWithBag('passwordUpdate', [
            'current_password' => ['required', 'string'],
            'password' => [
                'required',
                'confirmed',
                Password::min(8)->mixedCase()->numbers()->symbols(),
            ],
        ], [
            'current_password.required' => 'Kata sandi saat ini wajib diisi.',
            'password.required' => 'Kata sandi baru wajib diisi.',
            'password.confirmed' => 'Konfirmasi kata sandi baru tidak cocok.',
        ]);

        if (! Hash::check((string) $validated['current_password'], (string) $user->password)) {
            if ($request->expectsJson()) {
                return response()->json([
                    'message' => 'Kata sandi saat ini tidak sesuai.',
                    'errors' => ['current_password' => ['Kata sandi saat ini tidak sesuai.']],
                ], 422);
            }

            return redirect()
                ->route('profile.edit', ['tab' => 'keamanan'])
                ->withErrors(['current_password' => 'Kata sandi saat ini tidak sesuai.'], 'passwordUpdate');
        }

        $user->password = $validated['password'];
        $user->save();

        if ($request->expectsJson()) {
            return response()->json([
                'ok' => true,
                'message' => 'Kata sandi akun berhasil diperbarui.',
            ]);
        }

        return redirect()
            ->route('profile.edit', ['tab' => 'keamanan'])
            ->with('status', 'Kata sandi akun berhasil diperbarui.');
    }

    /**
     * @return array<string, mixed>
     */
    private function profilePayload(\App\Models\User $user): array
    {
        $displayName = $user->nama ?? $user->name ?? $user->email;
        $initials = collect(preg_split('/\s+/', trim((string) $displayName)))
            ->filter()
            ->take(2)
            ->map(fn ($part) => mb_strtoupper(mb_substr($part, 0, 1)))
            ->implode('');

        return [
            'nama' => $displayName,
            'email' => $user->email,
            'no_hp' => $user->no_hp,
            'bio' => $user->bio,
            'photo_url' => filled($user->photo) ? Storage::url($user->photo) : null,
            'initials' => $initials !== '' ? $initials : 'U',
        ];
    }
}
