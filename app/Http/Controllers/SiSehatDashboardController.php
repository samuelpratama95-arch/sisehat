<?php

namespace App\Http\Controllers;

use App\Services\AnalisisKesehatanService;
use App\Models\HasilAnalisisKesehatan;
use App\Models\Umkm;
use Illuminate\Http\Request;

class SiSehatDashboardController extends Controller
{
    protected $analisisService;

    public function __construct(AnalisisKesehatanService $analisisService)
    {
        $this->analisisService = $analisisService;
    }

    public function showAnalisisFaktor($id_umkm)
    {
        $periodeAktif = 'Q3 2023';

        // 1. Ambil data agregat analisis
        $dashboardData = HasilAnalisisKesehatan::where('id_umkm', $id_umkm)
                            ->where('periode', $periodeAktif)
                            ->first();

        // 2. Jika data ringkasan belum ada, hitung otomatis lewat service
        if (!$dashboardData) {
            $this->analisisService->hitungStatistikUmkm($id_umkm, $periodeAktif);
            
            $dashboardData = HasilAnalisisKesehatan::where('id_umkm', $id_umkm)
                                ->where('periode', $periodeAktif)
                                ->first();
        }

        // Ambil profil UMKM berdasarkan primary key id_umkm
        $profilUmkm = Umkm::find($id_umkm);

        if (!$dashboardData) {
            abort(404, 'Data kuesioner responden belum tersedia untuk UMKM ID: ' . $id_umkm);
        }

        // 3. Logika Aturan Rekomendasi Manajemen Berbasis Nilai Mean
        $rekomendasiTinggi = [];
        $rekomendasiMenengah = [];

        if ($dashboardData->avg_ops < 3.00) {
            $rekomendasiTinggi[] = "Restrukturisasi Komunikasi Internal: Nilai stabilitas operasional Anda kritis (" . number_format($dashboardData->avg_ops, 2) . "). Disarankan mengadakan stand-up meeting harian untuk menyelaraskan alur kerja tim operasional.";
        } else {
            $rekomendasiMenengah[] = "Optimalkan SOP Operasional yang sudah berjalan agar konsistensi kerja tetap terjaga.";
        }

        if ($dashboardData->avg_ldi < 3.00) {
            $rekomendasiTinggi[] = "Pelatihan Manajemen & Kepemimpinan: Keterlibatan pemimpin dalam mendukung bawahan masih sangat rendah. Pemilik atau manajer perlu meluangkan waktu khusus untuk sesi feedback 1-on-1 dengan tim.";
        } elseif ($dashboardData->avg_ldi < 4.00) {
            $rekomendasiMenengah[] = "Delegasi Wewenang: Tingkatkan keterlibatan dengan memberikan kepercayaan supervisi skala kecil kepada kepala divisi.";
        }

        if ($dashboardData->avg_ov < 3.00) {
            $rekomendasiTinggi[] = "Penyelarasan Visi Misi: Banyak karyawan belum memahami arah bisnis Anda. Lakukan sosialisasi atau briefing ulang mengenai core values usaha.";
        }

        if ($dashboardData->avg_ect < 3.00) {
            $rekomendasiTinggi[] = "Audit Efisiensi Biaya: Performa ekonomi berada di bawah target internal. Segera evaluasi pengeluaran bulanan operasional dan cari titik kebocoran anggaran.";
        }

        $rekomendasiStrategis = [
            'tinggi'   => $rekomendasiTinggi,
            'menengah' => $rekomendasiMenengah,
        ];

        return view('sisehat.analisis_faktor', compact('dashboardData', 'profilUmkm', 'rekomendasiStrategis'));
    }
}