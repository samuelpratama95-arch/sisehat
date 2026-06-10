<?php

namespace App\Services;

use App\Models\HasilAnalisisKesehatan;
use App\Models\Question;
use App\Models\SurveyAnswer;
use App\Models\SurveySubmission;
use App\Models\Umkm;
use Illuminate\Support\Facades\DB;

class EmployeeSurveyService
{
    public static function periodeAktif(): string
    {
        $month = (int) now()->format('n');
        $quarter = (int) ceil($month / 3);

        return 'Q' . $quarter . ' ' . now()->format('Y');
    }

    public function simpanEmployee(
        int $idUmkm,
        string $namaResponden,
        array $answers,
        int $gender,
        ?int $idUser = null
    ): array {
        return $this->simpanSubmission($idUmkm, $namaResponden, $answers, 'employee', $idUser, $gender);
    }

    public function simpanOwner(
        int $idUmkm,
        string $namaResponden,
        array $answers,
        ?int $idUser = null
    ): array {
        return $this->simpanSubmission($idUmkm, $namaResponden, $answers, 'owner', $idUser, null);
    }

    private function simpanSubmission(
        int $idUmkm,
        string $namaResponden,
        array $answers,
        string $tipe,
        ?int $idUser = null,
        ?int $gender = null
    ): array {
        $periode = self::periodeAktif();

        $submission = SurveySubmission::create([
            'id_umkm' => $idUmkm,
            'id_user' => $idUser,
            'nama_responden' => $namaResponden,
            'gender' => $gender,
            'periode' => $periode,
            'tipe' => $tipe,
        ]);

        foreach ($answers as $idQuestion => $nilai) {
            SurveyAnswer::create([
                'id_submission' => $submission->id_submission,
                'id_question' => (int) $idQuestion,
                'nilai' => (int) $nilai,
            ]);
        }

        return $this->hitungGrafikUmkm($idUmkm, $periode);
    }

    /**
     * @deprecated use simpanEmployee()
     */
    public function simpanDanHitung(
        int $idUmkm,
        string $namaResponden,
        array $answers,
        ?int $idUser = null
    ): array {
        return $this->simpanEmployee($idUmkm, $namaResponden, $answers, 1, $idUser);
    }

    /**
     * Gabungkan rata-rata pilar dari survei karyawan & owner, simpan ke hasil_analisis.
     */
    public function hitungGrafikUmkm(int $idUmkm, ?string $periode = null): array
    {
        $periode = $periode ?? self::periodeAktif();
        $umkm = Umkm::find($idUmkm);

        if (!$umkm) {
            return ['factors' => [], 'skor_total' => 0, 'umkm' => null];
        }

        $employeeAvgs = $this->avgPilarPerTipe($idUmkm, 'employee');
        $ownerAvgs = $this->avgPilarPerTipe($idUmkm, 'owner');

        $avgIns = $ownerAvgs['INS'] ?? 0;
        $avgEct = $ownerAvgs['ECT'] ?? 0;
        $avgLdi = $employeeAvgs['LDI'] ?? 0;
        $avgWeq = $employeeAvgs['WEQ'] ?? 0;
        $avgOv = $this->gabungNilaiPilar($employeeAvgs['OV'] ?? null, $ownerAvgs['OV'] ?? null);
        $avgOps = $this->gabungNilaiPilar($employeeAvgs['OPS'] ?? null, $ownerAvgs['OPS'] ?? null);

        $sdOv = $this->standarDeviasi($this->nilaiPilarSemua($idUmkm, 'OV'));
        $sdLdi = $this->standarDeviasi($this->nilaiPilarSemua($idUmkm, 'LDI'));
        $sdIns = $this->standarDeviasi($this->nilaiPilarSemua($idUmkm, 'INS'));
        $sdOps = $this->standarDeviasi($this->nilaiPilarSemua($idUmkm, 'OPS'));
        $sdWeq = $this->standarDeviasi($this->nilaiPilarSemua($idUmkm, 'WEQ'));
        $sdEct = $this->standarDeviasi($this->nilaiPilarSemua($idUmkm, 'ECT'));

        $pillarsWithData = collect([$avgOv, $avgLdi, $avgIns, $avgOps, $avgWeq, $avgEct])->filter(fn ($v) => $v > 0);
        $skorMean = $pillarsWithData->isEmpty() ? 0 : $pillarsWithData->avg();
        $skorTotal = round($skorMean * 20, 2);

        $status = $skorTotal >= 75 ? 'STABIL' : ($skorTotal >= 50 ? 'PERLU PERHATIAN' : 'KRITIS');

        $totalKaryawan = SurveySubmission::where('id_umkm', $idUmkm)
            ->where('tipe', 'employee')
            ->count();

        $totalLaki = SurveySubmission::where('id_umkm', $idUmkm)
            ->where('tipe', 'employee')
            ->where('gender', 1)
            ->count();

        $totalPerempuan = SurveySubmission::where('id_umkm', $idUmkm)
            ->where('tipe', 'employee')
            ->where('gender', 2)
            ->count();

        HasilAnalisisKesehatan::updateOrCreate(
            ['id_umkm' => $idUmkm, 'periode' => $periode],
            [
                'avg_ov' => $avgOv,
                'avg_ldi' => $avgLdi,
                'avg_ins' => $avgIns,
                'avg_ops' => $avgOps,
                'avg_weq' => $avgWeq,
                'avg_ect' => $avgEct,
                'skor_total_kesehatan' => $skorTotal,
                'total_responden' => $totalKaryawan,
                'total_laki_laki' => $totalLaki,
                'total_perempuan' => $totalPerempuan,
                'status_keseluruhan' => $status,
                'sd_ov' => $sdOv,
                'sd_ldi' => $sdLdi,
                'sd_ins' => $sdIns,
                'sd_ops' => $sdOps,
                'sd_weq' => $sdWeq,
                'sd_ect' => $sdEct,
            ]
        );

        return [
            'umkm' => $umkm->nama_umkm,
            'periode' => $periode,
            'skor_total' => $skorTotal,
            'status' => $status,
            'total_responden' => $totalKaryawan,
            'total_laki_laki' => $totalLaki,
            'total_perempuan' => $totalPerempuan,
            'factors' => $this->formatFactors($avgOv, $avgLdi, $avgIns, $avgOps, $avgWeq, $avgEct),
        ];
    }

    private function avgPilarPerTipe(int $idUmkm, string $tipe): array
    {
        $rows = DB::table('survey_answers as sa')
            ->join('survey_submissions as ss', 'ss.id_submission', '=', 'sa.id_submission')
            ->join('questions as q', 'q.id_question', '=', 'sa.id_question')
            ->where('ss.id_umkm', $idUmkm)
            ->where('ss.tipe', $tipe)
            ->where('q.target_role', $tipe)
            ->select('q.pilar', 'sa.nilai')
            ->get();

        $grouped = $rows->groupBy('pilar');
        $result = [];

        foreach ($grouped as $pilar => $items) {
            $scores = $items->map(fn ($row) => $this->normalisasiNilai((int) $row->nilai, $pilar, $tipe));
            $result[$pilar] = round($scores->avg(), 2);
        }

        return $result;
    }

    private function normalisasiNilai(int $nilai, string $pilar, string $tipe): float
    {
        if ($tipe === 'owner' && $pilar === 'INS') {
            return match ($nilai) {
                1 => 1.0,
                2 => 3.0,
                3 => 5.0,
                default => (float) $nilai,
            };
        }

        return (float) $nilai;
    }

    private function gabungNilaiPilar(?float $employee, ?float $owner): float
    {
        if ($employee > 0 && $owner > 0) {
            return round(($employee + $owner) / 2, 2);
        }

        return $employee > 0 ? $employee : ($owner ?? 0);
    }

    public function getDashboardData(int $idUmkm): ?array
    {
        $base = $this->resolveAnalisisUmkm($idUmkm);
        if (!$base) {
            return null;
        }

        return $this->buildDashboardPayload($base['nama_umkm'], $base);
    }

    public function getAnalyticsData(int $idUmkm): ?array
    {
        $base = $this->resolveAnalisisUmkm($idUmkm);
        if (!$base) {
            return null;
        }

        $dashboard = $this->buildDashboardPayload($base['nama_umkm'], $base);
        $factorsDetail = $this->buildFactorsDetail($idUmkm, $base['factors']);
        $rekomendasi = $this->buildRekomendasiCards($base);

        $withScore = collect($factorsDetail)->filter(fn ($f) => $f['mean'] > 0);
        $tertinggi = $withScore->sortByDesc('mean')->first();
        $terendah = $withScore->sortBy('mean')->first();

        $sentimen = $this->hitungDistribusiSentimen($idUmkm);
        $totalJawaban = array_sum($sentimen);

        return array_merge($dashboard, [
            'factors_detail' => $factorsDetail,
            'data_table_rows' => $this->buildDataTableRows($factorsDetail),
            'radar' => [
                'organisasi' => collect($factorsDetail)->map(fn ($f) => round($f['mean'], 2))->values()->all(),
                'benchmark' => [3.5, 3.5, 3.5, 3.5, 3.5, 3.5],
            ],
            'highlight' => [
                'tertinggi' => $tertinggi ? [
                    'label' => $tertinggi['label_id'],
                    'score' => $tertinggi['mean'],
                ] : null,
                'terendah' => $terendah ? [
                    'label' => $terendah['label_id'],
                    'score' => $terendah['mean'],
                ] : null,
            ],
            'footer_rekomendasi' => $terendah
                ? 'Berdasarkan data survei, prioritaskan perbaikan pada **' . $terendah['label_id'] . '** (mean ' . number_format($terendah['mean'], 2) . ') untuk menjaga kesehatan organisasi di periode ' . $base['periode'] . '.'
                : null,
            'rekomendasi' => $rekomendasi,
            'insights' => [
                'skor_kesehatan' => (int) round($base['skor_total']),
                'partisipasi' => min(100, (int) $base['total_responden'] * 15),
                'sentimen_net' => $totalJawaban > 0
                    ? (int) round((($sentimen['positif'] - $sentimen['negatif']) / $totalJawaban) * 100)
                    : 0,
                'sentimen_distribusi' => $sentimen,
                'total_jawaban' => $totalJawaban,
                'ringkasan_teks' => $this->buildRingkasanEksekutif(
                    $base,
                    $tertinggi ? ['label' => $tertinggi['label_id'], 'score' => $tertinggi['mean']] : null,
                    $terendah ? ['label' => $terendah['label_id'], 'score' => $terendah['mean']] : null
                ),
            ],
            'validitas' => [
                'verified_pct' => $base['total_responden'] > 0 ? 100 : 0,
                'missing_total' => 0,
            ],
            'variabilitas' => $this->buildVariabilitasRingkasan($factorsDetail),
        ]);
    }

    public function umkmMemilikiSurvei(int $idUmkm): bool
    {
        return SurveySubmission::where('id_umkm', $idUmkm)->exists();
    }

    private function resolveAnalisisUmkm(int $idUmkm): ?array
    {
        $umkm = Umkm::find($idUmkm);
        if (!$umkm) {
            return null;
        }

        if (!$this->umkmMemilikiSurvei($idUmkm)) {
            return null;
        }

        $periode = self::periodeAktif();
        $this->hitungGrafikUmkm($idUmkm, $periode);

        $analisis = HasilAnalisisKesehatan::where('id_umkm', $idUmkm)
            ->where('periode', $periode)
            ->first();

        if (!$analisis) {
            $analisis = HasilAnalisisKesehatan::where('id_umkm', $idUmkm)
                ->orderByDesc('updated_at')
                ->first();
        }

        if (!$analisis) {
            return null;
        }

        $factors = $this->formatFactors(
            (float) $analisis->avg_ov,
            (float) $analisis->avg_ldi,
            (float) $analisis->avg_ins,
            (float) $analisis->avg_ops,
            (float) $analisis->avg_weq,
            (float) $analisis->avg_ect
        );

        if (!collect($factors)->contains(fn ($f) => $f['score'] > 0)) {
            return null;
        }

        return [
            'nama_umkm' => $umkm->nama_umkm,
            'periode' => $analisis->periode,
            'skor_total' => (float) $analisis->skor_total_kesehatan,
            'status' => $analisis->status_keseluruhan,
            'total_responden' => (int) $analisis->total_responden,
            'total_laki_laki' => (int) $analisis->total_laki_laki,
            'total_perempuan' => (int) $analisis->total_perempuan,
            'factors' => $factors,
            'avg' => [
                'ov' => (float) $analisis->avg_ov,
                'ldi' => (float) $analisis->avg_ldi,
                'ins' => (float) $analisis->avg_ins,
                'ops' => (float) $analisis->avg_ops,
                'weq' => (float) $analisis->avg_weq,
                'ect' => (float) $analisis->avg_ect,
            ],
        ];
    }

    /**
     * @return array<int, float>
     */
    private function nilaiPilarSemua(int $idUmkm, string $pilar): array
    {
        $tipes = match ($pilar) {
            'LDI', 'WEQ' => ['employee'],
            'INS', 'ECT' => ['owner'],
            default => ['employee', 'owner'],
        };

        $scores = [];

        foreach ($tipes as $tipe) {
            $rows = DB::table('survey_answers as sa')
                ->join('survey_submissions as ss', 'ss.id_submission', '=', 'sa.id_submission')
                ->join('questions as q', 'q.id_question', '=', 'sa.id_question')
                ->where('ss.id_umkm', $idUmkm)
                ->where('ss.tipe', $tipe)
                ->where('q.target_role', $tipe)
                ->where('q.pilar', $pilar)
                ->select('sa.nilai')
                ->get();

            foreach ($rows as $row) {
                $scores[] = $this->normalisasiNilai((int) $row->nilai, $pilar, $tipe);
            }
        }

        return $scores;
    }

    private function standarDeviasi(array $scores): float
    {
        $n = count($scores);
        if ($n < 2) {
            return 0;
        }

        $mean = array_sum($scores) / $n;
        $variance = 0.0;

        foreach ($scores as $score) {
            $variance += ($score - $mean) ** 2;
        }

        return round(sqrt($variance / $n), 2);
    }

    /**
     * @return array{mean: float, median: float, sd: float, min: float, max: float, n: int}
     */
    private function deskriptifStatistik(array $scores): array
    {
        if ($scores === []) {
            return ['mean' => 0, 'median' => 0, 'sd' => 0, 'min' => 0, 'max' => 0, 'n' => 0];
        }

        sort($scores);
        $n = count($scores);
        $mean = array_sum($scores) / $n;
        $mid = (int) floor($n / 2);
        $median = $n % 2 === 0
            ? ($scores[$mid - 1] + $scores[$mid]) / 2
            : $scores[$mid];

        return [
            'mean' => round($mean, 2),
            'median' => round($median, 2),
            'sd' => $this->standarDeviasi($scores),
            'min' => round(min($scores), 2),
            'max' => round(max($scores), 2),
            'n' => $n,
        ];
    }

    private function buildFactorsDetail(int $idUmkm, array $factors): array
    {
        $meta = [
            'OV' => ['label_id' => 'Nilai Organisasi', 'label_en' => 'Organizational values', 'icon' => 'ph-check-circle', 'icon_color' => '#05cd99', 'bar_class' => 'bg-blue'],
            'LDI' => ['label_id' => 'Keterlibatan Pemimpin', 'label_en' => 'Leader involvement', 'icon' => 'ph-users-three', 'icon_color' => '#4318ff', 'bar_class' => 'bg-blue-light2'],
            'INS' => ['label_id' => 'Sumber Daya', 'label_en' => 'Institutional resources', 'icon' => 'ph-archive-box', 'icon_color' => '#eab308', 'bar_class' => 'bg-red'],
            'OPS' => ['label_id' => 'Stabilitas Operasional', 'label_en' => 'Operational stability', 'icon' => 'ph-gear-six', 'icon_color' => '#ef4444', 'bar_class' => 'bg-gray'],
            'WEQ' => ['label_id' => 'Kualitas Kerja', 'label_en' => 'Quality of workplace', 'icon' => 'ph-shield-plus', 'icon_color' => '#05cd99', 'bar_class' => 'bg-warning'],
            'ECT' => ['label_id' => 'Performa Ekonomi', 'label_en' => 'Economic performance', 'icon' => 'ph-coin-vertical', 'icon_color' => '#4318ff', 'bar_class' => 'bg-warning'],
        ];

        return collect($factors)->map(function ($factor) use ($idUmkm, $meta) {
            $key = $factor['key'];
            $info = $meta[$key] ?? ['label_id' => $factor['label'], 'label_en' => $factor['label'], 'icon' => 'ph-chart-bar', 'icon_color' => '#64748b', 'bar_class' => 'bg-blue'];
            $stats = $this->deskriptifStatistik($this->nilaiPilarSemua($idUmkm, $key));
            $mean = $stats['n'] > 0 ? $stats['mean'] : (float) $factor['score'];
            $progress = $mean > 0 ? round(($mean / 5) * 100) : 0;

            return array_merge($info, $stats, [
                'key' => $key,
                'mean' => $mean,
                'missing' => 0,
                'progress' => $progress,
                'tag' => $this->factorTagForScore($mean),
            ]);
        })->values()->all();
    }

    private function factorTagForScore(float $score): array
    {
        if ($score <= 0) {
            return ['text' => '—', 'class' => 'tag-neutral'];
        }
        if ($score >= 4.0) {
            return ['text' => 'OPTIMAL', 'class' => 'tag-success-light'];
        }
        if ($score >= 3.0) {
            return ['text' => 'STABIL', 'class' => 'tag-blue-light'];
        }
        if ($score >= 2.5) {
            return ['text' => 'PENINJAUAN', 'class' => 'tag-warning-light'];
        }

        return ['text' => 'KRITIS', 'class' => 'tag-danger-light'];
    }

    private function buildDataTableRows(array $factorsDetail): array
    {
        return collect($factorsDetail)->map(fn ($f) => [
            'name' => $f['label_en'],
            'n' => $f['n'],
            'missing' => $f['missing'],
            'mean' => $f['mean'],
            'median' => $f['median'],
            'sd' => $f['sd'],
            'min' => $f['min'],
            'max' => $f['max'],
        ])->values()->all();
    }

    private function buildRekomendasiCards(array $base): array
    {
        $avg = $base['avg'];
        $cards = [];

        if ($avg['ops'] > 0 && $avg['ops'] < 3.0) {
            $cards[] = [
                'prioritas' => 'tinggi',
                'title' => 'Restrukturisasi Komunikasi Internal',
                'desc' => 'Stabilitas operasional kritis (' . number_format($avg['ops'], 2) . '). Disarankan stand-up meeting harian untuk menyelaraskan alur kerja tim.',
            ];
        } elseif ($avg['ops'] > 0) {
            $cards[] = [
                'prioritas' => 'menengah',
                'title' => 'Optimalkan SOP Operasional',
                'desc' => 'Pertahankan konsistensi proses operasional yang sudah berjalan baik.',
            ];
        }

        if ($avg['ldi'] > 0 && $avg['ldi'] < 3.0) {
            $cards[] = [
                'prioritas' => 'tinggi',
                'title' => 'Pelatihan Manajemen & Kepemimpinan',
                'desc' => 'Keterlibatan pemimpin masih rendah. Luangkan waktu feedback 1-on-1 dengan tim.',
            ];
        } elseif ($avg['ldi'] > 0 && $avg['ldi'] < 4.0) {
            $cards[] = [
                'prioritas' => 'menengah',
                'title' => 'Pemetaan Jenjang Karir',
                'desc' => 'Tingkatkan transparansi promosi dan pengembangan untuk retensi bakat jangka panjang.',
            ];
        }

        if ($avg['ov'] > 0 && $avg['ov'] < 3.0) {
            $cards[] = [
                'prioritas' => 'tinggi',
                'title' => 'Penyelarasan Visi Misi',
                'desc' => 'Sosialisasi ulang core values usaha agar karyawan memahami arah bisnis.',
            ];
        }

        if ($avg['ect'] > 0 && $avg['ect'] < 3.0) {
            $cards[] = [
                'prioritas' => 'tinggi',
                'title' => 'Audit Efisiensi Biaya',
                'desc' => 'Performa ekonomi di bawah target. Evaluasi pengeluaran operasional bulanan.',
            ];
        }

        if ($avg['weq'] >= 3.0) {
            $cards[] = [
                'prioritas' => 'rendah',
                'title' => 'Optimalisasi Ruang Kerja',
                'desc' => 'Kualitas tempat kerja relatif baik; pertahankan fasilitas yang mendukung produktivitas.',
            ];
        }

        if ($cards === []) {
            $cards[] = [
                'prioritas' => 'rendah',
                'title' => 'Pertahankan Momentum Positif',
                'desc' => 'Indikator survei dalam kondisi stabil. Lanjutkan monitoring berkala setiap kuartal.',
            ];
        }

        return $cards;
    }

    private function buildRingkasanEksekutif(array $base, ?array $tertinggi, ?array $terendah): string
    {
        $status = $base['status'];
        $n = $base['total_responden'];
        $parts = [
            'Kesehatan organisasi saat ini berada pada level **' . $status . '**',
            'dengan skor agregat ' . round($base['skor_total']) . ' dari 100',
        ];

        if ($n > 0) {
            $parts[] = 'berdasarkan ' . $n . ' responden survei periode ' . $base['periode'];
        }

        if ($tertinggi && $terendah) {
            $labelTinggi = $tertinggi['label'] ?? $tertinggi['label_id'] ?? 'faktor teratas';
            $labelRendah = $terendah['label'] ?? $terendah['label_id'] ?? 'faktor terendah';
            $skorTinggi = $tertinggi['score'] ?? $tertinggi['mean'] ?? 0;
            $skorRendah = $terendah['score'] ?? $terendah['mean'] ?? 0;
            $parts[] = '. Kekuatan utama terlihat pada **' . $labelTinggi . '** (' . number_format((float) $skorTinggi, 2) . ')';
            $parts[] = ', sementara **' . $labelRendah . '** (' . number_format((float) $skorRendah, 2) . ') memerlukan perhatian strategis';
        }

        return implode(' ', $parts) . '.';
    }

    /**
     * @return array{positif: int, netral: int, negatif: int}
     */
    private function hitungDistribusiSentimen(int $idUmkm): array
    {
        $buckets = ['positif' => 0, 'netral' => 0, 'negatif' => 0];
        $pillars = ['OV', 'LDI', 'INS', 'OPS', 'WEQ', 'ECT'];

        foreach ($pillars as $pilar) {
            foreach ($this->nilaiPilarSemua($idUmkm, $pilar) as $score) {
                if ($score >= 3.5) {
                    $buckets['positif']++;
                } elseif ($score >= 2.5) {
                    $buckets['netral']++;
                } else {
                    $buckets['negatif']++;
                }
            }
        }

        return $buckets;
    }

    private function buildVariabilitasRingkasan(array $factorsDetail): array
    {
        $withSd = collect($factorsDetail)->filter(fn ($f) => $f['sd'] > 0);

        if ($withSd->isEmpty()) {
            return ['label' => '—', 'range' => '—', 'progress' => 0, 'desc' => 'Belum cukup data untuk menghitung variabilitas.'];
        }

        $minSd = $withSd->min('sd');
        $maxSd = $withSd->max('sd');
        $lowestVar = $withSd->sortBy('sd')->first();

        return [
            'label' => $maxSd <= 1.0 ? 'LOW' : ($maxSd <= 1.5 ? 'MODERATE' : 'HIGH'),
            'range' => number_format($minSd, 2) . ' - ' . number_format($maxSd, 2),
            'progress' => min(100, (int) round(($maxSd / 2) * 100)),
            'desc' => 'Konsistensi tertinggi pada ' . ($lowestVar['label_id'] ?? 'faktor terkait') . ' (SD ' . number_format($lowestVar['sd'], 2) . ').',
        ];
    }

    private function buildDashboardPayload(string $namaUmkm, array $data): array
    {
        $komparasiFaktor = collect($data['factors'])->map(function ($f) {
            $score = (float) $f['score'];
            $color = '#4318ff';
            if ($score >= 3.0) {
                $color = '#4318ff';
            } elseif ($score >= 2.5) {
                $color = '#6ad2ff';
            } elseif ($score > 0 && $score < 2.0) {
                $color = '#ee5d50';
            } elseif ($score > 0) {
                $color = '#8f9bba';
            }

            return [
                'label' => $f['label'],
                'score' => $score,
                'color' => $color,
            ];
        })->values()->all();

        $kpis = collect($data['factors'])->map(function ($f) {
            $score = (float) $f['score'];

            return [
                'score' => $score,
                'progress' => $score > 0 ? round(($score / 5) * 100) : 0,
                'tag' => $this->kpiTagForScore($score),
            ];
        })->values()->all();

        $total = (int) ($data['total_responden'] ?? 0);
        $laki = (int) ($data['total_laki_laki'] ?? 0);
        $perempuan = (int) ($data['total_perempuan'] ?? 0);

        return [
            'umkm' => $namaUmkm,
            'periode' => $data['periode'] ?? self::periodeAktif(),
            'skor_total' => $data['skor_total'] ?? 0,
            'status' => $data['status'] ?? '—',
            'komparasiFaktor' => $komparasiFaktor,
            'kpis' => $kpis,
            'ringkasan' => [
                'total' => $total,
                'laki' => $laki,
                'perempuan' => $perempuan,
                'pct_laki' => $total > 0 ? round(($laki / $total) * 100) : 0,
                'pct_perempuan' => $total > 0 ? round(($perempuan / $total) * 100) : 0,
                'confidence' => $total > 0 ? min(95, 60 + $total * 5) : 0,
            ],
        ];
    }

    private function kpiTagForScore(float $score): array
    {
        if ($score <= 0) {
            return ['text' => '—', 'class' => 'tag-neutral'];
        }
        if ($score < 2.0) {
            return ['text' => '! KRITIS', 'class' => 'tag-danger'];
        }
        if ($score < 2.5) {
            return ['text' => 'RENDAH', 'class' => 'tag-warning'];
        }
        if ($score < 3.0) {
            return ['text' => 'STABIL', 'class' => 'tag-neutral'];
        }

        return ['text' => 'STABIL', 'class' => 'tag-success'];
    }

    public function formatFactors(float $ov, float $ldi, float $ins, float $ops, float $weq, float $ect): array
    {
        $map = [
            ['key' => 'OV', 'label' => 'Organizational Values', 'score' => $ov],
            ['key' => 'LDI', 'label' => 'Leader Involvement', 'score' => $ldi],
            ['key' => 'INS', 'label' => 'Institutional Resources', 'score' => $ins],
            ['key' => 'OPS', 'label' => 'Operational Stability', 'score' => $ops],
            ['key' => 'WEQ', 'label' => 'Quality of Workplace', 'score' => $weq],
            ['key' => 'ECT', 'label' => 'Economic Performance', 'score' => $ect],
        ];

        return array_map(function ($item) {
            $score = (float) $item['score'];
            $item['score'] = $score;
            $item['has_data'] = $score > 0;
            $item['color'] = $score >= 3.0 ? '#2563eb' : ($score >= 2.5 ? '#3b82f6' : ($score > 0 && $score < 2.0 ? '#ef4444' : '#cbd5e1'));

            return $item;
        }, $map);
    }
}
