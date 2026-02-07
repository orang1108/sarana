@extends('layouts.siswa')

@section('title', 'Dashboard')

@section('extra-css')
<style>
    .navbar {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(124, 58, 237, .15);
        padding: 1.5rem;
        margin-bottom: 2rem;
    }

    .welcome-text {
        font-weight: 700;
        color: #7c3aed;
        font-size: 1.5rem;
    }

    .card-menu {
        background: white;
        border-radius: 18px;
        box-shadow: 0 12px 30px rgba(124, 58, 237, .25);
        transition: 0.3s;
        cursor: pointer;
        border: 2px solid transparent;
    }

    .card-menu:hover {
        transform: translateY(-8px);
        box-shadow: 0 15px 40px rgba(124, 58, 237, .35);
        border-color: #7c3aed;
    }

    .chart-wrapper {
    position: relative;
    width: 100%;
    height: 200px; /* ✅ lebih kecil & clean */
}


    .icon-box {
        width: 80px;
        height: 80px;
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        color: white;
        border-radius: 18px;
        display: flex;
        align-items: center;
        justify-content: center;
        font-size: 40px;
    }

    .menu-title {
        font-weight: 700;
        color: #7c3aed;
        font-size: 1.3rem;
    }

    .stat-box {
        background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
        border-radius: 16px;
        padding: 1.5rem;
        text-align: center;
        border-left: 4px solid #7c3aed;
    }

    .stat-number {
        font-size: 2.5rem;
        font-weight: 700;
        color: #7c3aed;
    }
</style>
@endsection

@section('content')

{{-- STATISTIK --}}
@php
    $nis = auth()->user()->siswa->nis ?? '';
    $totalAspirasi = \App\Models\Aspirasi::where('nis', $nis)->count();
    $pending = \App\Models\Aspirasi::where('nis', $nis)->where('status', 'pending')->count();
    $proses = \App\Models\Aspirasi::where('nis', $nis)->where('status', 'proses')->count();
    $selesai = \App\Models\Aspirasi::where('nis', $nis)->where('status', 'selesai')->count();
@endphp




<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="stat-box">
            <i class="bi bi-chat-dots-fill mb-2" style="font-size: 2rem; color: #7c3aed;"></i>
            <div class="stat-number">{{ $totalAspirasi }}</div>
            <small class="text-muted">Total Aspirasi</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box">
            <i class="bi bi-clock-fill mb-2" style="font-size: 2rem; color: #7c3aed;"></i>
            <div class="stat-number">{{ $pending }}</div>
            <small class="text-muted">Pending</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box">
            <i class="bi bi-hourglass-split mb-2" style="font-size: 2rem; color: #7c3aed;"></i>
            <div class="stat-number">{{ $proses }}</div>
            <small class="text-muted">Proses</small>
        </div>
    </div>
    <div class="col-md-3">
        <div class="stat-box">
            <i class="bi bi-check-circle-fill mb-2" style="font-size: 2rem; color: #7c3aed;"></i>
            <div class="stat-number">{{ $selesai }}</div>
            <small class="text-muted">Selesai</small>
        </div>
    </div>
</div>

{{-- MENU CARDS --}}
<div class="row g-4">
    <div class="col-md-6">
        <a href="{{ route('siswa.aspirasi.create') }}" class="text-decoration-none">
            <div class="card card-menu p-4">
                <div class="text-center">
                    <div class="icon-box mx-auto mb-3">
                        <i class="bi bi-pencil-square"></i>
                    </div>
                    <h6 class="menu-title mb-2">Buat Aspirasi</h6>
                    <p class="text-muted mb-0">Kirim keluhan atau saran Anda</p>
                </div>
            </div>
        </a>
    </div>

    <div class="col-md-6">
        <a href="{{ route('siswa.aspirasi.history') }}" class="text-decoration-none">
            <div class="card card-menu p-4">
                <div class="text-center">
                    <div class="icon-box mx-auto mb-3">
                        <i class="bi bi-clock-history"></i>
                    </div>
                    <h6 class="menu-title mb-2">lihat histori aspirasi</h6>
                    <p class="text-muted mb-0">Lihat status dan feedback</p>
                </div>
            </div>
        </a>
    </div>
</div>
{{-- CHART ASPIRASI --}}
<div class="row mt-4">
    <div class="col-12">
        <div class="card shadow-lg border-0">
            <div class="card-body">
                <h5 class="fw-bold mb-3" style="color:#7c3aed">
                    <i class="bi bi-graph-up me-2"></i>Grafik Aspirasi
                </h5>

                <canvas id="aspirasiChart" height="120"></canvas>
            </div>
        </div>
    </div>
</div>

@endsection

@section('extra-js')
<script>
const ctx = document.getElementById('aspirasiChart');

new Chart(ctx, {
    type: 'line',
    data: {
        labels: ['Total', 'Pending', 'Proses', 'Selesai'],
        datasets: [{
            label: 'Jumlah Aspirasi',
            data: [
                {{ $totalAspirasi }},
                {{ $pending }},
                {{ $proses }},
                {{ $selesai }}
            ],
            borderColor: '#7c3aed',
            backgroundColor: 'rgba(124,58,237,.15)',
            tension: 0.4,
            fill: true,
            pointRadius: 6,
            pointBackgroundColor: '#7c3aed',
            pointBorderColor: '#fff',
            pointBorderWidth: 2
        }]
    },
    options: {
        responsive: true,
        plugins: {
            legend: { display: false }
        },
        scales: {
            y: {
                beginAtZero: true,
                ticks: { stepSize: 1 }
            }
        }
    }
});
</script>
@endsection


