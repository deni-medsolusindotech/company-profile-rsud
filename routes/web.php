<?php

use App\Exports\Survey;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\SkmController;
use App\Livewire\Pengaduan;
use App\Livewire\PortalBerita;
use App\Livewire\SkmInput;
use App\Livewire\TambahBerita;
use Illuminate\Support\Facades\Route;
use Maatwebsite\Excel\Facades\Excel;

Route::get('/assets/{folder}/{file}', App\Http\Controllers\AssetController::class);

Route::middleware(['guest'])->group(function () {
    Route::view('/', 'welcome');

    Route::get('profil', [ProfileController::class, 'profile']);
    Route::get('dokter&jadwal', [ProfileController::class, 'dokter_jadwal']);
    Route::get('informasi-tempat-tidur', [ProfileController::class, 'informasi_tempat_tidur']);
    Route::get('tarif-pelayanan', [ProfileController::class, 'tarif_pelayanan']);
    Route::get('kontak', [ProfileController::class, 'kontak']);
    Route::get('galleri', [ProfileController::class, 'galleri']);
    Route::get('hukum', [ProfileController::class, 'hukum']);
    Route::get('struktur-organisasi', [ProfileController::class, 'struktur_organisasi']);
    Route::post('/skm/save', [SkmController::class, 'save']);
    Route::get('/skm', SkmInput::class);
    Route::get('pelayanan-rawat-jalan', [ProfileController::class, 'pelayanan_rawat_jalan']);
    Route::get('pelayanan-gawat-darurat', [ProfileController::class, 'pelayanan_gawat_darurat']);
    Route::get('pelayanan-rawat-inap', [ProfileController::class, 'pelayanan_rawat_inap']);
    Route::get('pelayanan-rawat-intensif', [ProfileController::class, 'pelayanan_rawat_intensif']);
    Route::get('pelayanan-bedah-sentral', [ProfileController::class, 'pelayanan_bedah_sentral']);
    Route::get('pelayanan-laboratorium', [ProfileController::class, 'pelayanan_laboratorium']);
    Route::get('pelayanan-radiologi', [ProfileController::class, 'pelayanan_radiologi']);
    Route::get('pelayanan-farmasi', [ProfileController::class, 'pelayanan_farmasi']);
    Route::get('pelayanan-rujukan', [ProfileController::class, 'pelayanan_rujukan']);
    Route::get('pelayanan-ambulance', [ProfileController::class, 'pelayanan_ambulance']);
    Route::get('pelayanan-administrasi-pembayaran', [ProfileController::class, 'pelayanan_administrasi_pembayaran']);
    Route::get('pengaduan', Pengaduan::class);
});


Route::middleware([
    'auth:sanctum',
    config('jetstream.auth_session'),
    'verified',
])->group(function () {
    Route::get('/dashboard', App\Livewire\Dashboard::class)->name('dashboard');

    Route::get('/profile', App\Livewire\Profile\ProfileIndex::class)->name('profile');
    Route::get('portal-berita', PortalBerita::class);
    Route::get('portal-berita/tambah', TambahBerita::class);
    Route::get('/hasil-survey-kepuasan', App\Livewire\Skm\HasilSurveyKepuasan::class)->name('hasil-skm');
    Route::get('/laporan-pengaduan', App\Livewire\HasilPengaduan::class)->name('hasil-pengaduan');
    Route::get('/hasil-survey-kepuasan/export', function () {
        $start = request()->get('start');
        $end = request()->get('end');
        return Excel::download(new Survey($start, $end), 'survey kepuasan masyarakat.xlsx');
    })->name('export');
});
