<?php

namespace App\Http\Controllers;

use App\Models\Applicant;
use App\Models\Gallery;
use App\Models\NewsPost;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    #Untuk dashboard khusus admin
    public function view_dashboard(){
        return view('admin.dashboard', [
        'stats' => [
            'pendaftar'      => Applicant::count(),
            'pendaftar_baru' => Applicant::where('created_at', '>=', now()->subDays(7))->count(),
            'galeri'         => Gallery::count(),
            'event'          => Gallery::distinct('title')->count('title'),
            'news_pending'   => NewsPost::whereIn('moderation_status', ['pending', 'deletion_pending'])->count(),
        ],
        'latestRegistrants' => Applicant::latest()->take(5)->get(),
        'latestGalleries'   => Gallery::latest()->take(5)->get(),
    ]);
    }

    #untuk admin melihat pendaftarnya
    public function view_join() {
        $dataJoin = Applicant::all();

        return view('admin.pendaftar', compact('dataJoin'));
    }

    #buat pendaftar masuk
    public function join_index() {
        return view('auth.join');
    }

    public function join_add(Request $request){
        $request->validate([
            'nama' => 'required|string',
            'nim' => 'required|numeric|digits:8|unique:applicants,nim',
            'kampus' => 'required|string',
            'divisi' => 'required|string',
            'no_hp' => 'required|string',
            'detail' => 'required|string'
        ]);

        Applicant::create([
            'name' => $request->nama,
            'nim' => $request->nim,
            'kampus' => $request->kampus,
            'divisi' => $request->divisi,
            'no_hp' => $request->no_hp,
            'detail' => $request->detail,
        ]);
    }

    /**
     * Generate a random non-negative addition CAPTCHA with sum <= 10 and store answer in session.
     *
     * @return array{a: int, b: int}
     */
    private function generateLoginCaptcha(Request $request): array
    {
        $a = random_int(0, 10);
        $b = random_int(0, 10 - $a);

        $request->session()->put([
            'login_captcha_a' => $a,
            'login_captcha_b' => $b,
            'login_captcha_answer' => $a + $b,
        ]);

        return ['a' => $a, 'b' => $b];
    }

    public function refreshCaptcha(Request $request): JsonResponse
    {
        $captcha = $this->generateLoginCaptcha($request);

        return response()->json([
            'question' => "Berapa hasil dari {$captcha['a']} + {$captcha['b']}?",
        ]);
    }

    #login si admin & user
    public function log_index(Request $request) {
        if (! $request->session()->has('login_captcha_answer')) {
            $this->generateLoginCaptcha($request);
        }

        return view('auth.login', [
            'captchaA' => (int) $request->session()->get('login_captcha_a', 0),
            'captchaB' => (int) $request->session()->get('login_captcha_b', 0),
            'initialMode' => $request->query('mode') === 'register' ? 'register' : 'login',
        ]);
    }

    public function register_index(Request $request) {
        if (! $request->session()->has('login_captcha_answer')) {
            $this->generateLoginCaptcha($request);
        }

        return view('auth.login', [
            'captchaA' => (int) $request->session()->get('login_captcha_a', 0),
            'captchaB' => (int) $request->session()->get('login_captcha_b', 0),
            'initialMode' => 'register',
        ]);
    }

    public function log_admin(Request $request) {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
            'captcha' => ['required'],
        ], [
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
            'captcha.required' => 'Jawaban CAPTCHA wajib diisi.',
        ]);

        $expectedAnswer = $request->session()->get('login_captcha_answer');
        $submittedRaw = trim((string) $validated['captcha']);
        $isValidCaptcha = $expectedAnswer !== null
            && preg_match('/^\d+$/', $submittedRaw) === 1
            && (int) $submittedRaw <= 10
            && (int) $submittedRaw === (int) $expectedAnswer;

        if (! $isValidCaptcha) {
            $this->generateLoginCaptcha($request);

            return back()
                ->withErrors(['captcha' => 'Jawaban CAPTCHA tidak tepat. Silakan coba lagi.'])
                ->withInput($request->only('email'));
        }

        $user = User::where('email', $validated['email'])->first();

        if (! $user) {
            $this->generateLoginCaptcha($request);

            return back()
                ->withErrors(['email' => 'Email tidak ditemukan atau tidak sesuai.'])
                ->withInput($request->only('email'));
        }

        if (! Hash::check($validated['password'], $user->password)) {
            $this->generateLoginCaptcha($request);

            return back()
                ->withErrors(['password' => 'Kata sandi yang kamu masukkan salah.'])
                ->withInput($request->only('email'));
        }

        if (Auth::attempt(['email' => $validated['email'], 'password' => $validated['password']])) {
            $request->session()->regenerate();
            $request->session()->forget(['login_captcha_a', 'login_captcha_b', 'login_captcha_answer']);

            if (Auth::user()->role === 'admin') {
                return redirect()->route('admin.dashboard')->with('success', 'Login berhasil.');
            }

            return redirect()->intended(route('home.welcome'))->with('success', 'Login berhasil. Selamat datang kembali di RISE Community.');
        }

        $this->generateLoginCaptcha($request);

        return back()
            ->withErrors(['email' => 'Email dan kata sandi yang kamu masukkan tidak sesuai.'])
            ->withInput($request->only('email'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'nama' => [
                'required',
                'string',
                'max:120',
                function ($attribute, $value, $fail) {
                    if (trim((string) $value) === '') {
                        $fail('Nama lengkap wajib diisi dan tidak boleh hanya berisi spasi.');
                    }
                },
            ],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['required', 'regex:/^[0-9]{10,15}$/'],
            'password' => [
                'required',
                'string',
                'min:8',
                'regex:/[A-Z]/',
                'regex:/[a-z]/',
                'regex:/[0-9]/',
                'regex:/[^A-Za-z0-9\s]/',
            ],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'nama.max' => 'Nama lengkap maksimal 120 karakter.',
            'email.required' => 'Email wajib diisi.',
            'email.email' => 'Format email tidak valid.',
            'email.unique' => 'Email sudah terdaftar. Silakan gunakan email lain.',
            'no_hp.required' => 'Nomor HP wajib diisi.',
            'no_hp.regex' => 'Nomor HP hanya boleh berisi 10–15 digit angka.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.regex' => 'Kata sandi harus memenuhi seluruh persyaratan keamanan.',
        ]);

        if ($validator->fails()) {
            return back()
                ->withErrors($validator)
                ->withInput($request->except('password'))
                ->with('auth_mode', 'register');
        }

        $validated = $validator->validated();

        $user = User::create([
            'nama' => trim((string) $validated['nama']),
            'email' => strtolower(trim((string) $validated['email'])),
            'no_hp' => (string) $validated['no_hp'],
            'password' => Hash::make((string) $validated['password']),
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        $request->session()->forget(['login_captcha_a', 'login_captcha_b', 'login_captcha_answer']);

        return redirect()
            ->route('home.welcome')
            ->with('success', 'Pendaftaran berhasil. Selamat datang di RISE Community.');
    }

    public function logout_admin(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('auth.login');
    }
}
