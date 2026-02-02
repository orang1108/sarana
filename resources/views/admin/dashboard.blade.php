@extends('layouts.admin')

@section('title', 'Dashboard')

@section('extra-css')
<style>
    .navbar {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(124, 58, 237, .15);
        padding: 1.5rem;
    }

    .card-stat {
        border-radius: 18px;
        box-shadow: 0 10px 25px rgba(124, 58, 237, .2);
        background: white;
        transition: 0.3s;
        height: 100%;
    }

    .card-stat:hover {
        transform: translateY(-5px);
        box-shadow: 0 15px 35px rgba(124, 58, 237, .3);
    }

    .icon-box {
        width: 70px;
        height: 70px;
        border-radius: 16px;
        background: linear-gradient(135deg, #e9d5ff, #ddd6fe);
        display: flex;
        align-items: center;
        justify-content: center;
        color: #7c3aed;
        font-size: 32px;
    }

    .stat-number {
        font-size: 3rem;
        font-weight: 700;
        color: #7c3aed;
    }

    .recent-card {
        background: white;
        border-radius: 16px;
        box-shadow: 0 8px 20px rgba(124, 58, 237, .15);
        padding: 1.5rem;
    }

    .activity-item {
        padding: 1rem;
        border-left: 3px solid #7c3aed;
        background: #f3e8ff;
        border-radius: 8px;
        margin-bottom: 0.75rem;
    }
</style>
@endsection

@section('content')
{{-- NAVBAR --}}
<div class="navbar d-flex justify-content-between align-items-center mb-4">
    <h5 class="fw-bold mb-0" style="color: #7c3aed;">
        <i class="bi bi-house-door me-2"></i>Dashboard
    </h5>
    <span class="text-muted">
        Halo, <strong>{{ auth()->user()->name }}</strong>
    </span>
</div>

{{-- STATS CARDS --}}
<div class="row g-4 mb-4">
    <div class="col-md-3">
        <div class="card card-stat p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold d-block">Total Aspirasi</small>
                    <h3 class="stat-number mb-0">{{ $totalAspirasi }}</h3>
                    <small class="text-muted">Semua waktu</small>
                </div>
                <div class="icon-box">
                    <i class="bi bi-chat-dots-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold d-block">Pending</small>
                    <h3 class="stat-number mb-0">{{ $pending }}</h3>
                    <small class="text-muted">Belum ditangani</small>
                </div>
                <div class="icon-box">
                    <i class="bi bi-clock-fill"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold d-block">Proses</small>
                    <h3 class="stat-number mb-0">{{ $proses }}</h3>
                    <small class="text-muted">Sedang ditangani</small>
                </div>
                <div class="icon-box">
                    <i class="bi bi-hourglass-split"></i>
                </div>
            </div>
        </div>
    </div>

    <div class="col-md-3">
        <div class="card card-stat p-4">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <small class="text-muted fw-semibold d-block">Selesai</small>
                    <h3 class="stat-number mb-0">{{ $selesai }}</h3>
                    <small class="text-muted">Dengan feedback</small>
                </div>
                <div class="icon-box">
                    <i class="bi bi-check-circle-fill"></i>
                </div>
            </div>
        </div>
    </div>
</div>

{{-- RECENT ACTIVITY --}}
<div class="row">
    <div class="col-12">
        <div class="recent-card">
            <h5 class="fw-bold mb-4" style="color: #7c3aed;">
                <i class="bi bi-activity me-2"></i>Aktivitas Terkini
            </h5>

            @php
                $recentAspirations = \App\Models\Aspirasi::with(['kategori', 'siswa.user'])
                    ->latest()
                    ->take(5)
                    ->get();
            @endphp

            @forelse($recentAspirations as $asp)
                <div class="activity-item">
                    <div class="d-flex justify-content-between align-items-start">
                        <div>
                            <strong class="text-primary">{{ $asp->siswa->user->name ?? $asp->pelapor }}</strong>
                            <small class="text-muted d-block">{{ $asp->kategori->nama ?? '-' }} • {{ $asp->lokasi }}</small>
                            <small class="text-muted">{{ $asp->keterangan }}</small>
                        </div>
                        <div class="text-end">
                            <span class="badge
                                @if($asp->status == 'pending') bg-secondary
                                @elseif($asp->status == 'proses') bg-warning text-dark
                                @else bg-success
                                @endif">
                                {{ ucfirst($asp->status) }}
                            </span>
                            <small class="text-muted d-block mt-1">{{ $asp->created_at->diffForHumans() }}</small>
                        </div>
                    </div>
                </div>
            @empty
                <p class="text-muted text-center">Belum ada aktivitas</p>
            @endforelse
        </div>
    </div>
</div>
@endsection
