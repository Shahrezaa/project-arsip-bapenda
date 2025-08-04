<?php

use App\Http\Controllers\SesiController;
use App\Http\Controllers\SuperAdminController;
use App\Http\Controllers\BerkasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\HomeController;

use Illuminate\Support\Facades\Route;

// Rute Publik (Guest)
Route::get('/', function () {
    return redirect()->route('login');
});

Route::middleware(['guest'])->group(function () {
    Route::get('/login', [SesiController::class, 'index'])->name('login');
    Route::post('/login', [SesiController::class, 'login']);
});

// Rute yang Dapat Diakses oleh Setiap Pengguna yang Terautentikasi
Route::middleware(['auth'])->group(function () {
    // Logout
    Route::post('/logout', [SesiController::class, 'logout'])->name('logout');

    // Dashboard utama (mengarahkan berdasarkan peran pengguna, ditangani oleh SuperAdminController@beranda)
    Route::get('/dashboard', [SuperAdminController::class, 'beranda'])->name('dashboard.beranda');

    Route::view('/profil', 'layouts.profilpribadi')->name('profil.pribadi'); // Ini kemungkinan untuk profil pengguna umum
    Route::view('/upload-file', 'layouts.uploadfile')->name('upload.file'); // Ini kemungkinan untuk formulir unggah file umum

    // Rute Manajemen Berkas Umum
    // Rute-rute ini digunakan oleh 'pegawai' (untuk file mereka sendiri) dan 'admin'/'superAdmin' (untuk file orang lain).
    // Metode controller (uploadFile, deleteFile, saveKeterangan) berisi logika untuk memeriksa peran dan target_user_id.
    Route::post('/berkas/upload', [BerkasController::class, 'uploadFile'])->name('berkas.upload');
    Route::delete('/berkas/{id}', [BerkasController::class, 'deleteFile'])->name('berkas.delete');
    Route::post('/berkas/keterangan', [BerkasController::class, 'saveKeterangan'])->name('berkas.saveKeterangan');

        // Rute baru untuk submit semua perubahan berkas
    Route::post('/berkas/submit-changes', [BerkasController::class, 'submitAllChanges'])->name('berkas.submitAllChanges');

        // Route untuk halaman Kelola Berkas
    Route::get('/admin/kelola-berkas', [BerkasController::class, 'kelolaBerkas'])->name('admin.kelola.berkas');

    // Route untuk mendownload semua berkas yang difilter
    Route::get('/admin/berkas/download-all', [BerkasController::class, 'downloadAllBerkas'])->name('admin.berkas.download.all');

    Route::get('/berkas/{id}', [BerkasController::class, 'show'])->name('berkas.show');

});


// Rute Khusus SuperAdmin
Route::middleware(['auth', 'UserAkses:superAdmin'])->group(function () {
    Route::get('/dashboard.beranda/superAdmin', [SuperAdminController::class, 'superAdmin'])->name('dashboard.superAdmin');

    // Manajemen Admin (CRUD)
    Route::get('/tambah-admin', [SuperAdminController::class, 'formTambahAdmin'])->name('tambah.admin');
    Route::post('/simpan-admin', [SuperAdminController::class, 'simpanAdmin'])->name('simpan.admin');
    Route::get('/daftar-admin', [SuperAdminController::class, 'daftarAdmin'])->name('daftar.admin');
    Route::get('/kelola-admin', [SuperAdminController::class, 'kelolaAdmin'])->name('kelola.admin');
    Route::get('/admin/{id}/edit', [SuperAdminController::class, 'editAdmin'])->name('admin.edit');
    Route::put('/admin/{id}', [SuperAdminController::class, 'updateAdmin'])->name('admin.update');
    Route::delete('/admin/{id}/hapus', [SuperAdminController::class, 'hapusAdmin'])->name('admin.hapus');

    Route::get('/superadmin/ganti-password', [SuperAdminController::class, 'showChangePasswordFormSuperAdmin'])->name('superadmin.change-password');
    // Rute untuk memproses perubahan password
    Route::put('/superadmin/update-password', [SuperAdminController::class, 'updatePasswordSuperAdmin'])->name('superadmin.update-password');

});


// Rute Bersama Admin & SuperAdmin untuk Manajemen Pegawai dan Melihat Berkas
Route::middleware(['auth', 'UserAkses:admin,superAdmin'])->group(function () {
    // Dashboard Admin (jika berbeda dari dashboard SuperAdmin)
    Route::get('/dashboard.beranda/admin', [SuperAdminController::class, 'admin'])->name('dashboard.admin');

    // Profil Pegawai (Daftar Pegawai yang dapat dilihat/dikelola Admin/SuperAdmin)
    // Rute ini melayani tampilan profilpegawai.blade.php
    Route::get('/profil-pegawai', [SuperAdminController::class, 'profilPegawai'])->name('profil.pegawai');

    // Edit/Perbarui/Hapus Pegawai oleh Admin/SuperAdmin
    // Mengasumsikan UserController menangani tindakan-tindakan ini untuk konsistensi dengan cuplikan terakhir Anda
    Route::get('/pegawai/{id}/edit', [UserController::class, 'editPegawai'])->name('pegawai.edit');
    Route::put('/pegawai/{id}', [UserController::class, 'updatePegawai'])->name('pegawai.update');
    Route::delete('/pegawai/{id}', [UserController::class, 'hapusPegawai'])->name('pegawai.hapus');

    // Berkas Pegawai (Admin/SuperAdmin dapat melihat berkas pegawai lain)
    // Ini adalah rute yang menyebabkan 404 untuk SuperAdmin.
    // Sekarang secara eksplisit berada dalam grup yang dapat diakses oleh kedua peran.
    Route::get('/admin/berkas-pegawai/{user_id}', [BerkasController::class, 'showUserBerkas'])->name('admin.berkas.pegawai');

        // Tambah Peran Pegawai (oleh Super Admin)
    Route::get('/tambah-role/pegawai', [SuperAdminController::class, 'formTambahPegawai'])->name('tambah.pegawai');
    Route::post('/tambah-role/pegawai', [SuperAdminController::class, 'simpanPegawai'])->name('simpan.pegawai');

    Route::post('/berkas/clear-history', [SuperAdminController::class, 'clearDokumenHistory'])->name('berkas.clearHistory');

    Route::get('/admin/berkas/rekap', [BerkasController::class, 'exportRekap'])->name('admin.berkas.rekap');

    Route::put('/pegawai/{id}/reset-password', [UserController::class, 'resetPassword'])->name('pegawai.reset-password');

});


// Rute Khusus Pegawai
Route::middleware(['auth', 'UserAkses:pegawai'])->group(function () {
    Route::get('/dashboard.beranda/pegawai', [SuperAdminController::class, 'pegawai'])->name('dashboard.pegawai');

    // Berkas Pegawai (pegawai melihat dan mengelola berkasnya sendiri)
    Route::get('/pegawai/berkas', [BerkasController::class, 'index'])->name('pegawai.berkas');

    // Profil Pribadi Pegawai
    Route::get('/profil-saya', [SuperAdminController::class, 'profilSaya'])->name('pegawai.profil');
    Route::post('/profil-saya/update', [SuperAdminController::class, 'updateProfil'])->name('profil.update');
    Route::post('/profil/foto', [SuperAdminController::class, 'updateProfil'])->name('profil.foto'); // Rute ini ditangani oleh updateProfil
    Route::post('/profil-saya/password', [SuperAdminController::class, 'changePassword'])->name('profil.password'); // Nama metode yang benar
    Route::get('/dashboard/beranda', [SuperAdminController::class, 'berandaPegawai'])->name('beranda.pegawai');

});

Route::middleware(['auth', 'checkRole:pegawai'])->group(function () {
    // Rute untuk menampilkan profil pegawai (sudah ada)
    Route::get('/profil', [UserController::class, 'profil'])->name('profil');
    Route::post('/profil/update', [UserController::class, 'updateProfil'])->name('profil.update');

    // Tambahkan Rute untuk menangani perubahan password
    Route::post('/profil/change-password', [UserController::class, 'changePasswordPegawai'])->name('profil.change.password');

    Route::post('/update-password', [UserController::class, 'updatePassword'])->name('update.password');
});