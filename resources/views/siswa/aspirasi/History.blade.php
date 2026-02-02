@extends('layouts.siswa')

@section('title', 'Histori Aspirasi')

@section('extra-css')
<style>
    .main-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(124, 58, 237, .25);
        padding: 2rem;
    }

    .page-title {
        font-weight: 700;
        color: #7c3aed;
        text-align: center;
        margin-bottom: 2rem;
    }

    .table thead th {
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        color: white;
        font-weight: 600;
        border: none;
        padding: 1rem;
    }

    .table tbody tr:hover {
        background-color: #f3e8ff;
    }

    .badge {
        padding: 8px 12px;
        border-radius: 10px;
        font-weight: 600;
    }
</style>
@endsection

@section('content')
<div class="main-card">
    <h3 class="page-title">
        <i class="bi bi-clock-history me-2"></i>Histori Aspirasi Saya
    </h3>

    @if($aspirasis->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <h5 class="mt-3">Belum ada aspirasi</h5>
            <p>Anda belum pernah mengirim aspirasi</p>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%">No</th>
                        <th style="width: 20%">Kategori</th>
                        <th style="width: 20%">Lokasi</th>
                        <th style="width: 15%">Status</th>
                        <th style="width: 40%">Feedback</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aspirasis as $index => $a)
                    <tr>
                        <td class="text-center fw-bold">{{ $index + 1 }}</td>
                        <td>
                            <i class="bi bi-tag-fill text-primary me-2"></i>
                            {{ $a->kategori->nama }}
                        </td>
                        <td>{{ $a->lokasi }}</td>
                        <td class="text-center">
                            <span class="badge
                                @if($a->status == 'pending') bg-secondary
                                @elseif($a->status == 'proses') bg-warning text-dark
                                @else bg-success
                                @endif">
                                {{ ucfirst($a->status) }}
                            </span>
                        </td>
                        <td>
                            @if($a->feedback)
                                <small class="text-primary fw-semibold">
                                    <i class="bi bi-chat-left-text me-1"></i>
                                    {{ $a->feedback }}
                                </small>
                            @else
                                <small class="text-muted fst-italic">Belum ada feedback</small>
                            @endif
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
