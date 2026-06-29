<?php

use App\Http\Controllers\ProfileController;
use App\Http\Controllers\AdminController;
use App\Http\Controllers\OrangTuaController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('welcome');
});


// ==========================================
// RUTE DASHBOARD CERDAS (Mendeteksi Role)
// ==========================================
Route::get('/dashboard', function (\Illuminate\Http\Request $request) {
    if ($request->user()->role === 'admin') {
        return app(AdminController::class)->dashboard($request);
    }
    return app(OrangTuaController::class)->dashboard();
})->middleware(['auth', 'verified'])->name('dashboard');


// ==========================================
// RUTE PEMBAYARAN ORANG TUA (MIDTRANS)
// ==========================================
Route::post('/ortu/bayar/buat-token', [OrangTuaController::class, 'buatToken'])
    ->middleware(['auth', 'verified'])->name('ortu.bayar.token');

Route::post('/ortu/bayar/sukses', [OrangTuaController::class, 'suksesBayar'])
    ->middleware(['auth', 'verified'])->name('ortu.bayar.sukses');


// ==========================================
// RUTE REKAP PEMBAYARAN SPP ORANG TUA
// ==========================================
Route::middleware(['auth', 'verified'])->group(function () {
    // Halaman rekap pembayaran SPP
    Route::get('/ortu/rekap-pembayaran', [OrangTuaController::class, 'rekapPembayaran'])
        ->name('ortu.rekap');

    // Cetak / Download PDF bukti pembayaran per transaksi
    Route::get('/ortu/rekap-pembayaran/{id}/pdf', [OrangTuaController::class, 'cetakBuktiPdf'])
        ->name('ortu.rekap.pdf');

    // Download PDF rekap keseluruhan
    Route::get('/ortu/rekap-pembayaran/pdf/semua', [OrangTuaController::class, 'cetakRekapPdf'])
        ->name('ortu.rekap.pdf.semua');

    // ==========================================
    // RUTE GANTI PASSWORD ORANG TUA
    // ==========================================
    Route::middleware(['auth', 'verified'])->group(function () {
        Route::get('/ortu/ganti-password', [OrangTuaController::class, 'gantiPassword'])->name('ortu.password.edit');
        Route::put('/ortu/ganti-password', [OrangTuaController::class, 'updatePassword'])->name('ortu.password.update');
    });
});


// ==========================================
// RUTE PROFIL BAWAAN BREEZE
// ==========================================
Route::middleware('auth')->group(function () {
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});


// ==========================================
// RUTE KHUSUS ADMIN TPQ
// ==========================================
Route::middleware(['auth', 'admin'])->prefix('admin')->group(function () {

    // Rute Siswa & SPP Manual
    Route::get('/siswa', [AdminController::class, 'dataSiswa'])->name('admin.siswa');
    Route::post('/siswa', [AdminController::class, 'storeSiswa'])->name('admin.siswa.store');
    Route::put('/siswa/{id}', [AdminController::class, 'updateSiswa'])->name('admin.siswa.update');
    // Route::delete('/siswa/{id}', [AdminController::class, 'destroySiswa'])->name('admin.siswa.destroy');
    Route::post('/siswa/{id}/reset-password', [AdminController::class, 'resetPassword'])->name('admin.siswa.reset-password');
    Route::post('/spp/{student_id}/lunas', [AdminController::class, 'ubahLunas'])->name('admin.spp.lunas');

    // RUTE ARSIP SISWA 
    Route::post('/siswa/{id}/arsip', [AdminController::class, 'pindahArsip'])->name('admin.siswa.arsip');
    Route::get('/arsip-siswa', [AdminController::class, 'halamanArsip'])->name('admin.siswa.halaman-arsip');
    Route::post('/siswa/{id}/kembalikan', [AdminController::class, 'kembalikanArsip'])->name('admin.siswa.kembalikan');
    Route::delete('/siswa/{id}/permanen', [AdminController::class, 'hapusPermanen'])->name('admin.siswa.permanen');

    // Rute Keuangan / Pemasukan
    Route::get('/pemasukan', [AdminController::class, 'pemasukan'])->name('admin.pemasukan');
    Route::post('/pemasukan', [AdminController::class, 'storePemasukan'])->name('admin.pemasukan.store');
    Route::get('/pemasukan/pdf', [AdminController::class, 'exportPemasukanPdf'])->name('admin.pemasukan.pdf');
    Route::get('/pemasukan/excel', [AdminController::class, 'exportPemasukanExcel'])->name('admin.pemasukan.excel');
    Route::put('/pemasukan/{id}', [AdminController::class, 'updatePemasukan'])->name('admin.pemasukan.update');
    Route::delete('/pemasukan/{id}', [AdminController::class, 'destroyPemasukan'])->name('admin.pemasukan.destroy');

    // Rute Keuangan / Pengeluaran
    Route::get('/pengeluaran', [AdminController::class, 'pengeluaran'])->name('admin.pengeluaran');
    Route::post('/pengeluaran', [AdminController::class, 'storePengeluaran'])->name('admin.pengeluaran.store');
    Route::put('/pengeluaran/{id}', [AdminController::class, 'updatePengeluaran'])->name('admin.pengeluaran.update');
    Route::delete('/pengeluaran/{id}', [AdminController::class, 'destroyPengeluaran'])->name('admin.pengeluaran.destroy');
    Route::get('/pengeluaran/pdf', [AdminController::class, 'exportPengeluaranPdf'])->name('admin.pengeluaran.pdf');
    Route::get('/pengeluaran/excel', [AdminController::class, 'exportPengeluaranExcel'])->name('admin.pengeluaran.excel');

    // Rute Gaji Guru TPQ
    Route::get('/gaji-guru', [AdminController::class, 'gajiGuru'])->name('admin.gaji');
    Route::post('/gaji-guru', [AdminController::class, 'storeGuru'])->name('admin.gaji.store');
    Route::put('/gaji-guru/{id}', [AdminController::class, 'updateGuru'])->name('admin.gaji.update');
    Route::delete('/gaji-guru/{id}', [AdminController::class, 'destroyGuru'])->name('admin.gaji.destroy');
    Route::post('/gaji-guru/bayar/{id}', [AdminController::class, 'bayarGaji'])->name('admin.gaji.bayar');

    // Rute Laporan Keuangan & Export
    Route::get('/laporan', [AdminController::class, 'laporan'])->name('admin.laporan');
    Route::get('/laporan/pdf', [AdminController::class, 'exportPdf'])->name('admin.laporan.pdf');
    Route::get('/laporan/excel', [AdminController::class, 'exportExcel'])->name('admin.laporan.excel');
});

// Simulasi Callback/Webhook Pembayaran Online
Route::post('/spp/callback-online', function (\Illuminate\Http\Request $request) {
    $user_id = $request->user_id;
    $bulan = $request->bulan;
    $tahun = $request->tahun;

    \App\Models\SppPayment::updateOrCreate(
        ['user_id' => $user_id, 'bulan' => $bulan, 'tahun' => $tahun],
        ['status' => 'Sudah Lunas', 'metode' => 'Online']
    );

    \App\Models\Finance::create([
        'jenis' => 'Pemasukan',
        'kategori' => 'SPP',
        'nominal' => 30000,
        'deskripsi' => 'SPP Online bulan ' . $bulan . ' ' . $tahun,
        'tanggal' => now(),
    ]);

    return response()->json(['message' => 'Pembayaran online berhasil dikonfirmasi sistem']);
})->name('spp.online.callback');

require __DIR__.'/auth.php';
