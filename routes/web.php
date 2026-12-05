
<?php

use Illuminate\Support\Facades\Route;

// Models
use App\Models\User;
use App\Models\School;
use App\Models\Library;

// User Controllers
use App\Http\Controllers\LocationController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\FavoriteController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\LibraryFavoriteController;

// Admin Controllers
use App\Http\Controllers\Admin\AdminDashboardController;
use App\Http\Controllers\Admin\AdminSchoolController;
use App\Http\Controllers\Admin\AdminUserController;
use App\Http\Controllers\Admin\ActivityLogController;
use App\Http\Controllers\Admin\AdminLibraryController;
use App\Http\Controllers\Admin\SettingController;


/*
|--------------------------------------------------------------------------
| LANDING PAGE
|--------------------------------------------------------------------------
*/

Route::get('/', function () {
    return view('welcome', [
        'totalUsers'    => User::count(),
        'totalSchools'  => School::count(),
        'totalLibraries' => Library::count(),
    ]);
})->name('home');


/*
|--------------------------------------------------------------------------
| USER ROUTES
|--------------------------------------------------------------------------
|
| Seluruh route di dalam group ini membutuhkan autentikasi.
|
*/

Route::middleware(['auth'])->group(function () {

    /*
    |--------------------------------------------------------------------------
    | DASHBOARD USER
    |--------------------------------------------------------------------------
    */

    Route::get('/dashboard', function () {
        return view('dashboard');
    })->name('dashboard');


    /*
    |--------------------------------------------------------------------------
    | PERPUSTAKAAN
    |--------------------------------------------------------------------------
    */

    // Daftar perpustakaan
    Route::get('/perpustakaan', [LibraryController::class, 'index'])
        ->name('libraries.index');

    // Detail perpustakaan
    Route::get('/perpustakaan/{library}', [LibraryController::class, 'show'])
        ->name('libraries.show');


    /*
    |--------------------------------------------------------------------------
    | FAVORIT PERPUSTAKAAN
    |--------------------------------------------------------------------------
    */

    // Daftar perpustakaan favorit
    Route::get('/favorit-perpustakaan', [LibraryFavoriteController::class, 'index'])
        ->name('libraries.favorites');

    // Tambah perpustakaan ke favorit
    Route::post('/perpustakaan/{library}/favorit', [LibraryFavoriteController::class, 'store'])
        ->name('libraries.favorite.store');

    // Hapus perpustakaan dari favorit
    Route::delete('/perpustakaan/{library}/favorit', [LibraryFavoriteController::class, 'destroy'])
        ->name('libraries.favorite.destroy');


    /*
    |--------------------------------------------------------------------------
    | DAFTAR SEKOLAH
    |--------------------------------------------------------------------------
    |
    | Menampilkan daftar sekolah dengan filter:
    | - Pencarian
    | - Jenjang pendidikan
    | - Kota
    | - Kecamatan
    | - Kelurahan
    |
    */

    Route::get('/pendidikan/sekolah', [SchoolController::class, 'index'])
        ->name('pendidikan.schools');


    /*
    |--------------------------------------------------------------------------
    | DETAIL SEKOLAH
    |--------------------------------------------------------------------------
    */

    Route::get('/pendidikan/sekolah/{school}', [SchoolController::class, 'show'])
        ->name('pendidikan.school.detail');


    /*
    |--------------------------------------------------------------------------
    | PENDIDIKAN BERDASARKAN JENJANG
    |--------------------------------------------------------------------------
    |
    | Contoh:
    | /pendidikan/TK
    | /pendidikan/SD
    | /pendidikan/SMP
    | /pendidikan/SMA
    | /pendidikan/SMK
    | /pendidikan/UNIVERSITAS
    |
    */

    Route::get('/pendidikan/{level}', [SchoolController::class, 'byLevel'])
        ->name('pendidikan.level');


    /*
    |--------------------------------------------------------------------------
    | FAVORIT SEKOLAH
    |--------------------------------------------------------------------------
    */

    // Daftar sekolah favorit
    Route::get('/favorit', [FavoriteController::class, 'index'])
        ->name('favorites.index');

    // Tambah sekolah ke favorit
    Route::post('/pendidikan/sekolah/{school}/favorite', [FavoriteController::class, 'store'])
        ->name('favorites.store');

    // Hapus sekolah dari favorit
    Route::delete('/pendidikan/sekolah/{school}/favorite', [FavoriteController::class, 'destroy'])
        ->name('favorites.destroy');


    /*
    |--------------------------------------------------------------------------
    | LOCATION API
    |--------------------------------------------------------------------------
    |
    | Kota
    |   ↓
    | Kecamatan
    |   ↓
    | Kelurahan
    |
    */

    // Daftar semua kota
    Route::get('/locations/cities', [LocationController::class, 'cities'])
        ->name('locations.cities');

    // Daftar kecamatan berdasarkan kota
    Route::get('/locations/cities/{city}/districts', [LocationController::class, 'districts'])
        ->name('locations.districts');

    // Daftar kelurahan berdasarkan kecamatan
    Route::get('/locations/districts/{district}/villages', [LocationController::class, 'villages'])
        ->name('locations.villages');

});


/*
|--------------------------------------------------------------------------
| ADMIN ROUTES
|--------------------------------------------------------------------------
|
| Seluruh route di dalam group ini membutuhkan:
| 1. User sudah login.
| 2. User memiliki role admin.
|
*/

Route::middleware(['auth', 'admin'])
    ->prefix('admin')
    ->name('admin.')
    ->group(function () {

        /*
        |--------------------------------------------------------------------------
        | DASHBOARD ADMIN
        |--------------------------------------------------------------------------
        */

        Route::get('/dashboard', [AdminDashboardController::class, 'index'])
            ->name('dashboard');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PENGGUNA
        |--------------------------------------------------------------------------
        */

        // Daftar pengguna
        Route::get('/users', [AdminUserController::class, 'index'])
            ->name('users.index');

        // Tambah atau edit pengguna
        Route::get('/users/{user}/edit', [AdminUserController::class, 'edit'])
            ->name('users.edit');

        // Detail pengguna
        Route::get('/users/{user}', [AdminUserController::class, 'show'])
            ->name('users.show');

        // Perbarui data pengguna
        Route::put('/users/{user}', [AdminUserController::class, 'update'])
            ->name('users.update');

        // Perbarui role pengguna
        Route::patch('/users/{user}/role', [AdminUserController::class, 'updateRole'])
            ->name('users.updateRole');

        // Hapus pengguna
        Route::delete('/users/{user}', [AdminUserController::class, 'destroy'])
            ->name('users.destroy');


        /*
        |--------------------------------------------------------------------------
        | RIWAYAT AKTIVITAS
        |--------------------------------------------------------------------------
        */

        // Daftar riwayat aktivitas
        Route::get('/activity-logs', [ActivityLogController::class, 'index'])
            ->name('activity-logs.index');

        // Export Excel
        Route::get('/activity-logs/export/excel', [ActivityLogController::class, 'exportExcel'])
            ->name('activity-logs.export.excel');

        // Export PDF
        Route::get('/activity-logs/export/pdf', [ActivityLogController::class, 'exportPdf'])
            ->name('activity-logs.export.pdf');

        // Detail riwayat aktivitas
        Route::get('/activity-logs/{activityLog}', [ActivityLogController::class, 'show'])
            ->name('activity-logs.show');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN PERPUSTAKAAN
        |--------------------------------------------------------------------------
        */

        Route::resource('libraries', AdminLibraryController::class);


        /*
        |--------------------------------------------------------------------------
        | PENGATURAN WEBSITE
        |--------------------------------------------------------------------------
        */

        // Halaman pengaturan
        Route::get('/settings', [SettingController::class, 'index'])
            ->name('settings.index');

        // Simpan pengaturan
        Route::put('/settings', [SettingController::class, 'update'])
            ->name('settings.update');


        /*
        |--------------------------------------------------------------------------
        | MANAJEMEN SEKOLAH
        |--------------------------------------------------------------------------
        |
        | CRUD:
        | GET       /admin/schools
        | GET       /admin/schools/create
        | POST      /admin/schools
        | GET       /admin/schools/{school}
        | GET       /admin/schools/{school}/edit
        | PUT/PATCH /admin/schools/{school}
        | DELETE    /admin/schools/{school}
        |
        */

        Route::resource('schools', AdminSchoolController::class);

    });


/*
|--------------------------------------------------------------------------
| AUTHENTICATION
|--------------------------------------------------------------------------
*/

require __DIR__ . '/auth.php';
