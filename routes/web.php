<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\SekolahController;
use App\Http\Controllers\KriteriaPenilaianController;
use App\Http\Controllers\TahunAjaranController;
use App\Http\Controllers\GuruController;
use App\Http\Controllers\KarakterController;
use App\Http\Controllers\SiswaController;
use App\Http\Controllers\KelasController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\CapaianPerkembanganController;
use App\Http\Controllers\IndikatorController;
use App\Http\Controllers\PengumumanController;
use App\Http\Controllers\AnggotaKelasController;
use App\Http\Controllers\DataKarakterController;
use App\Http\Controllers\DataSikapMuliaController;
use App\Http\Controllers\HasilCapaianController;
use App\Http\Controllers\IndikatorCapaianController;
use App\Http\Controllers\KehadiranController;
use App\Http\Controllers\KesehatanGigiController;
use App\Http\Controllers\KondisiTubuhController;
use App\Http\Controllers\KesehatanMulutController;
use App\Http\Controllers\KesehatanMataController;
use App\Http\Controllers\KebersihanSiswaController;
use App\Http\Controllers\NilaiKarakterController;
use App\Http\Controllers\KesehatanTelingaController;
use App\Http\Controllers\PdfController;
use App\Http\Controllers\CatatanController;
use App\Http\Controllers\HafalanController;
use App\Http\Controllers\MateriController;
use App\Http\Controllers\NilaiHafalanController;
use App\Http\Controllers\MateriHafalanController;
use App\Http\Controllers\SikapMuliaController;
use App\Http\Controllers\SikapController;
use App\Http\Controllers\NilaiSikapMuliaController;
use App\Http\Controllers\NarasiController;
use Sabberworm\CSS\Property\Import;
use App\Http\Controllers\CatatanSikapController;



Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return view('auth.login');
});

Auth::routes();

Route::prefix('admin')->middleware(['auth'])->group(function () {

    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::middleware(['role:admin'])->group(function () {
        Route::resource('pengumuman', PengumumanController::class)->except(['show'])->whereNumber('pengumuman');
        Route::resource('sekolah', SekolahController::class)->except(['create','show','edit','destroy'])->whereNumber('sekolah');
        Route::resource('tahun_ajaran', TahunAjaranController::class);
        Route::resource('anggota-kelas', AnggotaKelasController::class)->parameters([
            'anggota-kelas' => 'anggotaKelas'
        ]);

        Route::resource('guru', GuruController::class);
        Route::get('/guru/{id}/edit-password', [GuruController::class, 'editPassword'])->name('guru.edit-password');
        Route::put('/guru/{id}/update-password', [GuruController::class, 'updatePassword'])->name('guru.update-password');
        Route::put('/guru/{id}/update-user', [GuruController::class, 'updateUser'])->name('guru.update-user');
        Route::post('/guru/import', [GuruController::class, 'import'])->name('guru.import');

        Route::post('/kelas/duplicate', [KelasController::class, 'duplicateFromPreviousSemester'])->name('kelas.duplicate');
        Route::resource('kelas', KelasController::class)->parameters(['kelas' => 'kelas']);
        
        Route::post('/siswa/import', [SiswaController::class, 'import'])->name('siswa.import');
        Route::resource('siswa', SiswaController::class)->except(['show'])->whereNumber('siswa');;

        Route::resource('kriteria', KriteriaPenilaianController::class)->parameters(['kriteria' => 'kriteriapenilaian']);
        Route::post('/karakter/duplicate', [KarakterController::class, 'duplicateFromPreviousSemester'])->name('karakter.duplicate');
        Route::resource('karakter', KarakterController::class)->except(['show']);
        Route::resource('capaian-perkembangan', CapaianPerkembanganController::class);
        Route::post('/indikator/duplicate', [IndikatorController::class, 'duplicateFromPreviousSemester'])->name('indikator.duplicate');
        Route::resource('indikator', IndikatorController::class);
        Route::post('/indikator/import', [IndikatorController::class, 'import'])->name('indikator.import');
        Route::resource('capaian-hafalan', HafalanController::class);
        Route::post('/materi/duplicate', [MateriController::class, 'duplicateFromPreviousSemester'])->name('materi.duplicate');
        Route::resource('materi', MateriController::class);
        Route::post('/materi/import', [MateriController::class, 'import'])->name('materi.import');
        Route::post('sikap-mulia/duplicate', [SikapMuliaController::class, 'duplicateFromPreviousSemester'])->name('sikap-mulia.duplicate');
        Route::resource('sikap-mulia', SikapMuliaController::class)->parameters([
            'sikap-mulia' => 'sikap_mulia'
        ]);

        Route::resource('sikap', SikapController::class);

    });

    Route::middleware(['role:admin|guru'])->group(function () {
        Route::resource('pdf', PdfController::class)->only(['show', 'index']);
    });

});

Route::prefix('guru')->middleware(['auth', 'role:guru'])->group(function () {
    
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    Route::resource('anggota-kelas', AnggotaKelasController::class)->parameters([
            'anggota-kelas' => 'anggotaKelas'
        ]);
    Route::resource('data-karakter', DataKarakterController::class)->only(['index']);
    Route::resource('data-sikap-mulia', DataSikapMuliaController::class)->only(['index']);

    Route::get('/indikator-{kategori}', [IndikatorCapaianController::class, 'index'])->name('indikator-capaian.index');
    Route::resource('indikator-capaian', IndikatorCapaianController::class)->except(['create','show','edit','update'])->whereNumber('indikator-capaian');

    Route::get('/materi-{kategori}', [MateriHafalanController::class, 'index'])->name('materi-hafalan.index');
    Route::resource('materi-hafalan', MateriHafalanController::class)->except(['create','show','edit','update'])->whereNumber('materi-hafalan');

    Route::resource('kondisi-tubuh', KondisiTubuhController::class)->only(['index','update'])->whereNumber('kondisi-tubuh');
    Route::resource('kebersihan-siswa', KebersihanSiswaController::class)->only(['index','update'])->whereNumber('kebersihan-siswa');
    Route::resource('mata', KesehatanMataController::class)->only(['index','update'])->whereNumber('mata');
    Route::resource('kesehatan-telinga', KesehatanTelingaController::class)
        ->except(['create','show','store','edit','destroy'])
        ->parameters(['kesehatan-telinga' => 'telinga'])
        ->whereNumber('telinga');
    Route::resource('gigi', KesehatanGigiController::class)->only(['index','update'])->whereNumber('gigi');
    Route::resource('mulut', KesehatanMulutController::class)->only(['index','update'])->whereNumber('mulut');

    Route::resource('kehadiran', KehadiranController::class)->only(['index','update'])->whereNumber('kehadiran');
    Route::resource('nilai-karakter', NilaiKarakterController::class)->except(['create','show','edit','destroy'])->whereNumber('nilai-karakter');

    Route::get('/hasil-capaian/{slug}', [HasilCapaianController::class, 'index'])->name('hasil-capaian.kategori');
    Route::resource('hasil-capaian', HasilCapaianController::class)->except(['create','show','edit','destroy'])->whereNumber('hasil-capaian');

    Route::get('/nilai-hafalan/{slug}', [NilaiHafalanController::class, 'index'])->name('nilai-hafalan.kategori');
    Route::resource('nilai-hafalan', NilaiHafalanController::class)->except(['create', 'show', 'edit', 'destroy'])->whereNumber('nilai-hafalan');
            
    Route::get('/sikap-mulia/{slug}', [SikapMuliaController::class, 'index'])->name('sikap-mulia.kategori');
    Route::resource('sikap-mulia', SikapMuliaController::class)->except(['create','show','edit','destroy'])->whereNumber('sikap-mulia');
    
    Route::get('/nilai-sikap/{slug}', [NilaiSikapMuliaController::class, 'index'])->name('nilai-sikap.kategori');
    Route::resource('nilai-sikap', NilaiSikapMuliaController::class)->except(['create', 'show', 'edit', 'destroy'])->whereNumber('nilai-sikap');

   Route::resource('/catatan', CatatanController::class);

   Route::resource('catatan-sikap', CatatanSikapController::class)->parameters([
        'catatan-sikap' => 'catatanSikap' 
    ]);

    Route::resource('narasi', NarasiController::class)
        ->parameters(['narasi' => 'anggotaKelas'])
        ->only(['edit', 'update', 'destroy']);

});