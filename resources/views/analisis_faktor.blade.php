@extends('layouts.app') {{-- Sesuaikan dengan nama file layout master template proyek Anda --}}

@section('content')
<div class="container-fluid py-4" style="background-color: #f8f9fa;">
    
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h2 class="font-weight-bold" style="color: #1e293b;">Analisis Faktor Organisasi</h2>
                <p class="text-muted">
                    Unit UMKM: <span class="badge badge-primary px-2 py-1">{{ $profilUmkm->nama_umkm ?? 'Nama UMKM' }}</span> 
                    | Sektor: <strong>{{ $profilUmkm->jenis_bisnis ?? '-' }}</strong>
                    | Periode: <span class="badge badge-dark">{{ $dashboardData->periode ?? 'Q3 2023' }}</span>
                </p>
            </div>
            <div>
                <button class="btn btn-outline-secondary btn-sm mr-2">Terakhir 30 Hari</button>
                <button class="btn btn-primary btn-sm">Filter Lanjutan</button>
            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-lg-8 mb-4 mb-lg-0">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px; min-height: 450px;">
                <div class="d-flex justify-content-between align-items-center mb-3">
                    <h5 class="font-weight-bold" style="color: #334155;">Perbandingan Mean Antar Faktor</h5>
                    <span class="text-muted small">Visualisasi Radar Kesehatan Organisasi</span>
                </div>
                <div class="chart-container" style="position: relative; height: 350px; width: 100%;">
                    <canvas id="radarChartKesehatan"></canvas>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card border-0 shadow-sm text-white p-4 d-flex flex-column justify-content-between" 
                 style="background: linear-gradient(135deg, #0f172a 0%, #1e293b 100%); border-radius: 12px; min-height: 450px;">
                
                <div>
                    <div class="d-flex align-items-center mb-3">
                        <i class="fas fa-users mr-2 text-info" style="font-size: 1.2rem;"></i>
                        <h5 class="font-weight-bold m-0">Ringkasan Sampel</h5>
                    </div>
                    <hr class="border-secondary my-3">
                    
                    <p class="text-uppercase tracking-wider small text-muted mb-1">Total Responden (N)</p>
                    <h1 class="display-4 font-weight-bold mb-4" style="color: #38bdf8;">{{ $dashboardData->total_responden ?? 0 }}</h1>
                    
                    <div class="row mb-4">
                        <div class="col-6 border-right border-secondary">
                            <p class="small text-muted mb-1">Laki-laki</p>
                            <h4 class="font-weight-bold m-0">{{ $dashboardData->total_laki_laki ?? 0 }}</h4>
                            <small class="text-info">{{ $dashboardData->total_responden > 0 ? round(($dashboardData->total_laki_laki / $dashboardData->total_responden) * 100) : 0 }}%</small>
                        </div>
                        <div class="col-6 pl-3">
                            <p class="small text-muted mb-1">Perempuan</p>
                            <h4 class="font-weight-bold m-0">{{ $dashboardData->total_permailan ?? 0 }}</h4>
                            <small class="text-info">{{ $dashboardData->total_responden > 0 ? round(($dashboardData->total_perempuan / $dashboardData->total_responden) * 100) : 0 }}%</small>
                        </div>
                    </div>
                </div>

                <div>
                    <p class="small text-muted mb-1">Status Kesehatan Keseluruhan</p>
                    <div class="d-flex align-items-center">
                        <span class="spinner-grow spinner-grow-sm text-success mr-2" role="status"></span>
                        <h4 class="font-weight-bold text-success m-0 tracking-wide">{{ $dashboardData->status_keseluruhan ?? 'STABIL' }}</h4>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <div class="row mb-4">
        <div class="col-12">
            <div class="card border-0 shadow-sm p-4" style="border-radius: 12px;">
                <h5 class="font-weight-bold mb-4" style="color: #334155;">
                    <i class="fas fa-lightbulb text-warning mr-2"></i>Rekomendasi Strategis yang Direkomendasikan
                </h5>

                <div class="mb-4">
                    <h6 class="text-danger font-weight-bold mb-2">
                        <i class="fas fa-exclamation-circle mr-2"></i>Prioritas Tinggi (Butuh Tindakan Segera)
                    </h6>
                    @if(isset($rekomendasiStrategis['tinggi']) && count($rekomendasiStrategis['tinggi']) > 0)
                        <div class="list-group">
                            @foreach($rekomendasiStrategis['tinggi'] as $item)
                                <div class="list-group-item list-group-item-danger border-0 mb-2 shadow-sm" style="border-radius: 8px;">
                                    <i class="fas fa-arrow-right text-danger mr-2"></i>{{ $item }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small class="pl-4" style="font-style: italic;">Tidak ada kendala kritis. Semua pilar berjalan optimal.</p>
                    @endif
                </div>

                <div class="mb-3">
                    <h6 class="text-warning font-weight-bold mb-2">
                        <i class="fas fa-info-circle mr-2"></i>Prioritas Menengah (Peningkatan Mutu)
                    </h6>
                    @if(isset($rekomendasiStrategis['menengah']) && count($rekomendasiStrategis['menengah']) > 0)
                        <div class="list-group">
                            @foreach($rekomendasiStrategis['menengah'] as $item)
                                <div class="list-group-item list-group-item-warning border-0 mb-2 shadow-sm" style="border-radius: 8px; background-color: #fef3c7; color: #92400e;">
                                    <i class="fas fa-chevron-right mr-2" style="color: #b45309;"></i>{{ $item }}
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-muted small class="pl-4" style="font-style: italic;">Tidak ada tindakan prioritas menengah.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <div class="row mb-2">
        <div class="col-12 mb-3">
            <h5 class="font-weight-bold" style="color: #334155;">Detail Nilai & Variabilitas Pilar Kesehatan</h5>
        </div>
    </div>

    <div class="row">
        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 10px; border-left: 5px solid #3b82f6;">
                <h6 class="font-weight-bold text-secondary mb-2">Nilai Organisasi (OV)</h6>
                <div class="d-flex justify-content-between">
                    <span>Mean: <strong class="text-dark">{{ number_format($dashboardData->avg_ov ?? 0, 2) }}</strong></span>
                    <span>Variabilitas (SD): <strong class="text-muted">{{ number_format($dashboardData->sd_ov ?? 0, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 10px; border-left: 5px solid #10b981;">
                <h6 class="font-weight-bold text-secondary mb-2">Keterlibatan Pemimpin (LDI)</h6>
                <div class="d-flex justify-content-between">
                    <span>Mean: <strong class="text-dark">{{ number_format($dashboardData->avg_ldi ?? 0, 2) }}</strong></span>
                    <span>Variabilitas (SD): <strong class="text-muted">{{ number_format($dashboardData->sd_ldi ?? 0, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 10px; border-left: 5px solid #ef4444;">
                <h6 class="font-weight-bold text-secondary mb-2">Sumber Daya (INS)</h6>
                <div class="d-flex justify-content-between">
                    <span>Mean: <strong class="text-dark">{{ number_format($dashboardData->avg_ins ?? 0, 2) }}</strong></span>
                    <span>Variabilitas (SD): <strong class="text-muted">{{ number_format($dashboardData->sd_ins ?? 0, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 10px; border-left: 5px solid #64748b;">
                <h6 class="font-weight-bold text-secondary mb-2">Stabilitas Operasional (OPS)</h6>
                <div class="d-flex justify-content-between">
                    <span>Mean: <strong class="text-dark">{{ number_format($dashboardData->avg_ops ?? 0, 2) }}</strong></span>
                    <span>Variabilitas (SD): <strong class="text-muted">{{ number_format($dashboardData->sd_ops ?? 0, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 10px; border-left: 5px solid #f59e0b;">
                <h6 class="font-weight-bold text-secondary mb-2">Kualitas Kerja (WEQ)</h6>
                <div class="d-flex justify-content-between">
                    <span>Mean: <strong class="text-dark">{{ number_format($dashboardData->avg_weq ?? 0, 2) }}</strong></span>
                    <span>Variabilitas (SD): <strong class="text-muted">{{ number_format($dashboardData->sd_weq ?? 0, 2) }}</strong></span>
                </div>
            </div>
        </div>

        <div class="col-md-4 mb-4">
            <div class="card border-0 shadow-sm p-3" style="border-radius: 10px; border-left: 5px solid #8b5cf6;">
                <h6 class="font-weight-bold text-secondary mb-2">Performa Ekonomi (ECT)</h6>
                <div class="d-flex justify-content-between">
                    <span>Mean: <strong class="text-dark">{{ number_format($dashboardData->avg_ect ?? 0, 2) }}</strong></span>
                    <span>Variabilitas (SD): <strong class="text-muted">{{ number_format($dashboardData->sd_ect ?? 0, 2) }}</strong></span>
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

{{-- INTEGRASI JAVASCRIPT CHART.JS DINAMIS --}}
@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<script>
    document.addEventListener("DOMContentLoaded", function () {
        const ctx = document.getElementById('radarChartKesehatan').getContext('2d');
        
        const dataKesehatan = {
            labels: [
                'Nilai Organisasi (OV)', 
                'Keterlibatan Pemimpin (LDI)', 
                'Sumber Daya (INS)', 
                'Stabilitas Operasional (OPS)', 
                'Kualitas Kerja (WEQ)', 
                'Performa Ekonomi (ECT)'
            ],
            datasets: [{
                label: 'Rata-rata Kelompok UMKM',
                data: [
                    {{ $dashboardData->avg_ov ?? 0 }},
                    {{ $dashboardData->avg_ldi ?? 0 }},
                    {{ $dashboardData->avg_ins ?? 0 }},
                    {{ $dashboardData->avg_ops ?? 0 }},
                    {{ $dashboardData->avg_weq ?? 0 }},
                    {{ $dashboardData->avg_ect ?? 0 }}
                ],
                fill: true,
                backgroundColor: 'rgba(59, 130, 246, 0.18)', 
                borderColor: 'rgba(59, 130, 246, 1)',
                pointBackgroundColor: 'rgba(59, 130, 246, 1)',
                pointBorderColor: '#fff',
                pointHoverBackgroundColor: '#fff',
                pointHoverBorderColor: 'rgba(59, 130, 246, 1)',
                borderWidth: 2
            }]
        };

        const config = {
            type: 'radar',
            data: dataKesehatan,
            options: {
                responsive: true,
                maintainAspectRatio: false,
                plugins: {
                    legend: {
                        position: 'top',
                    }
                },
                scales: {
                    r: {
                        angleLines: { display: true },
                        grid: { color: 'rgba(0, 0, 0, 0.08)' },
                        suggestedMin: 1, 
                        suggestedMax: 5, 
                        ticks: {
                            stepSize: 1
                        }
                    }
                }
            }
        };

        new Chart(ctx, config);
    });
</script>
@endpush