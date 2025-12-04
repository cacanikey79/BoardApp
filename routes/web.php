<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use App\Http\Controllers\BoardController;
use App\Http\Controllers\TaskController;
use App\Http\Controllers\ProfileController;

// Halaman utama → redirect ke daftar board
Route::get('/', fn() => redirect()->route('boards.index'))->name('home');

// ⚡ Route DataTables (harus di luar group)
Route::get('/boards/datatables', [BoardController::class, 'datatables'])->name('boards.datatables');


Route::prefix('boards')->name('boards.')->group(function () {

   Route::get('/chart-data', [BoardController::class, 'chartData'])->name('chartData');

    // Boards utama
    Route::get('/', [BoardController::class, 'index'])->name('index');
    Route::post('/quick-create', [BoardController::class, 'quickCreate'])->name('quickCreate');

    // Trash Board → harus di atas route dinamis
    Route::get('/trash', [BoardController::class, 'trash'])->name('trash');
    Route::patch('/{id}/restore', [BoardController::class, 'restore'])->name('restore');
    Route::delete('/{id}/delete-permanent', [BoardController::class, 'deletePermanent'])->name('delete_permanent');

    // ⚡ EXPORT Excel & PDF — HARUS DI ATAS route /{board}
    Route::get('/{board}/export', [BoardController::class, 'export'])->name('export');
    Route::get('/{board}/export/pdf', [BoardController::class, 'exportPdf'])->name('exportPdf');

    // Board detail & action
    Route::get('/{board}', [BoardController::class, 'show'])->name('show');
    Route::post('/{board}/invite', [BoardController::class, 'invite'])->name('invite');
    Route::delete('/{board}', [BoardController::class, 'destroy'])->name('destroy');
    Route::post('/{board}/update-title', [BoardController::class, 'updateTitle'])->name('updateTitle');
});

// Tasks
Route::prefix('tasks')->name('tasks.')->group(function () {
    Route::post('/', [TaskController::class, 'store'])->name('store');
    Route::patch('/toggle/{task}', [TaskController::class, 'toggle'])->name('toggle');
    Route::get('/{task}/edit', [TaskController::class, 'edit'])->name('edit');
    Route::put('/{task}', [TaskController::class, 'update'])->name('update');
    Route::delete('/{task}', [TaskController::class, 'destroy'])->name('destroy');
});

// Login & Sign Up
Route::get('/login', fn() => view('templates.login'))->name('login');
Route::get('/sign-up', fn() => view('templates.signup'))->name('sign_up');

// Proses Login
Route::post('/login', function (Request $request) {
    $credentials = $request->only('email', 'password');
    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->route('boards.index');
    }
    return back()->with('error', 'Email atau password salah.');
})->name('loginAuth');

// Proses Sign Up
Route::post('/sign-up', function (Request $request) {
    $validated = $request->validate([
        'first_name' => 'required|string|max:255',
        'last_name'  => 'required|string|max:255',
        'email'      => 'required|string|email|max:255|unique:users',
        'password'   => 'required|string|min:6|confirmed',
    ]);

    $user = \App\Models\User::create([
        'name'     => $validated['first_name'].' '.$validated['last_name'],
        'email'    => $validated['email'],
        'password' => bcrypt($validated['password']),
    ]);

    Auth::login($user);
    return redirect()->route('boards.index');
})->name('signUpAuth');

// Logout
Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect()->route('boards.index');
})->name('logout');

// Tes email
Route::get('/test-email', function () {
    Mail::raw('Ini adalah email tes dari Laravel.', function ($message) {
        $message->to('nikeishabilqisjessar@smkwikrama.sch.id')->subject('Tes Email Laravel');
    });
    return 'Email telah dikirim (cek inbox/spam).';
});

// Profil
Route::middleware(['auth'])->group(function () {
    Route::get('/profile', [ProfileController::class, 'show'])->name('profile.show');
    Route::get('/profile/edit', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::put('/profile', [ProfileController::class, 'update'])->name('profile.update');
});

// Landing
Route::get('/landing', fn() => view('landing'))->name('landing');
