<?php

use App\Http\Controllers\AboutController;
use App\Http\Controllers\ActivityController;
use App\Http\Controllers\Admin\GalleryController as AdminGalleryController;
use App\Http\Controllers\Admin\NewsController as AdminNewsController;
use App\Http\Controllers\Admin\ProgramController as AdminProgramController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\ContactController;
use App\Http\Controllers\HomeController;
use App\Http\Controllers\MemberController;
use App\Http\Controllers\NewsController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\ProgramController;
use App\Http\Controllers\TeamController;
use Illuminate\Support\Facades\Route;

// Public Website Routes
Route::get('/', [HomeController::class, 'index'])->name('home.welcome');
Route::get('/beranda', [HomeController::class, 'index'])->name('home');
Route::get('/tentang-kami', [AboutController::class, 'index'])->name('about');
Route::get('/programs', [ProgramController::class, 'index'])->name('programs.index');
Route::get('/programs/{program:slug}', [ProgramController::class, 'show'])->name('programs.show');
Route::post('/programs/{program:slug}/checkout', [ProgramController::class, 'checkout'])
    ->middleware('auth')
    ->name('programs.checkout');
Route::get('/activities', [ActivityController::class, 'index'])->name('activities.index');
Route::get('/team', [TeamController::class, 'index'])->name('team.index');
Route::get('/team/tim-inti', [TeamController::class, 'core'])->name('team.core');
Route::get('/team/{slug}', [TeamController::class, 'show'])->name('team.show');
Route::get('/news', [NewsController::class, 'index'])->name('news.index');
Route::get('/news/{news:slug}', [NewsController::class, 'show'])->name('news.show');
Route::get('/contact', [ContactController::class, 'index'])->name('contact.index');
Route::post('/contact', [ContactController::class, 'send'])
    ->middleware('throttle:5,1')
    ->name('contact.send');

// Guest Auth & Join Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'log_index'])->name('auth.login');
    Route::post('/login', [AuthController::class, 'log_admin'])->name('auth.adlogin');
    Route::get('/login/captcha', [AuthController::class, 'refreshCaptcha'])->name('auth.captcha.refresh');
    Route::redirect('/admin/login', '/login');
    Route::get('/daftar', [AuthController::class, 'register_index'])->name('auth.register.form');
    Route::post('/register', [AuthController::class, 'register'])->name('auth.register');

    Route::get('/join', [AuthController::class, 'join_index'])->name('auth.join');
    Route::post('/join', [AuthController::class, 'join_add'])->name('auth.add');
});

// Authenticated User Profile Routes
Route::middleware(['auth'])->group(function () {
    Route::post('/logout', [AuthController::class, 'logout_admin'])->name('auth.logout');
    
    Route::get('/profil', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profil', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profil/foto', [ProfileController::class, 'destroyPhoto'])->name('profile.photo.destroy');
    Route::put('/profil/password', [ProfileController::class, 'updatePassword'])->name('profile.password.update');

    Route::prefix('admin/news')->group(function () {
        Route::get('/my', [AdminNewsController::class, 'mine'])->name('admin.news.mine');
        Route::get('/create', [AdminNewsController::class, 'create'])->name('admin.news.create');
        Route::post('/', [AdminNewsController::class, 'store'])->name('admin.news.store');
        Route::get('/{news}/edit', [AdminNewsController::class, 'edit'])->name('admin.news.edit');
        Route::put('/{news}', [AdminNewsController::class, 'update'])->name('admin.news.update');
        Route::delete('/{news}', [AdminNewsController::class, 'destroy'])->name('admin.news.destroy');
    });
});

// Authenticated Admin Routes
Route::middleware(['auth', 'admin.role'])->prefix('admin')->group(function () {

    Route::get('/dashboard', [AuthController::class, 'view_dashboard'])->name('admin.dashboard');
    Route::get('/join/view', [AuthController::class, 'view_join'])->name('join.index');

    Route::get('/divisi', [MemberController::class, 'index'])->name('member.index');
    Route::post('/divisi/add', [MemberController::class, 'addMember'])->name('member.add');
    Route::delete('/divisi/delete/{id}', [MemberController::class, 'deleteMember'])->name('member.delete');

    Route::name('admin.')->group(function () {
        Route::resource('galleries', AdminGalleryController::class);
        Route::resource('programs', AdminProgramController::class)->except(['show']);
        Route::resource('news', AdminNewsController::class)->except(['show', 'create', 'store', 'edit', 'update', 'destroy']);
        Route::post('/news/{news}/approve', [AdminNewsController::class, 'approve'])->name('news.approve');
        Route::post('/news/{news}/reject', [AdminNewsController::class, 'reject'])->name('news.reject');
        Route::post('/news/{news}/approve-delete', [AdminNewsController::class, 'approveDelete'])->name('news.approve-delete');
        Route::post('/news/{news}/reject-delete', [AdminNewsController::class, 'rejectDelete'])->name('news.reject-delete');
    });
});
