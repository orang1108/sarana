@extends('layouts.admin')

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
        margin-bottom: 2rem;
    }

    .table thead th {
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        color: white;
        font-weight: 600;
        border: none;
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
    <h3 class="page-title text-center">
        <i class="bi bi-clock-history me-2"></i>Histori Aspirasi
    </h3>

    @if($aspirasis->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <h5 class="mt-3">Belum ada aspirasi yang diberi feedback</h5>
        </div>
    @else
        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%">No</th>
                        <th style="width: 12%">Pelapor</th>
                        <th style="width: 8%">NIS</th>
                        <th style="width: 10%">Kategori</th>
                        <th style="width: 10%">Lokasi</th>
                        <th style="width: 15%">Keterangan</th>
                        <th style="width: 8%">Status</th>
                        <th style="width: 20%">Feedback</th>
                        <th style="width: 12%">Tanggal</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aspirasis as $index => $asp)
                    <tr>
                        <td class="text-center fw-bold">{{ $index + 1 }}</td>
                        <td>{{ $asp->siswa->user->name ?? $asp->pelapor }}</td>
                        <td class="text-center">{{ $asp->nis }}</td>
                        <td>
                            <span class="badge bg-info text-white">
                                {{ $asp->kategori->nama ?? '-' }}
                            </span>
                        </td>
                        <td>{{ $asp->lokasi }}</td>
                        <td><small>{{ Str::limit($asp->keterangan, 40) }}</small></td>
                        <td class="text-center">
                            <span class="badge bg-success">
                                <i class="bi bi-check-circle me-1"></i>Selesai
                            </span>
                        </td>
                        <td><small class="text-primary">{{ $asp->feedback }}</small></td>
                        <td class="text-center">
                            <small>
                                {{ $asp->updated_at->format('d/m/Y') }}<br>
                                <span class="text-muted">{{ $asp->updated_at->format('H:i') }}</span>
                            </small>
                        </td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        <div class="text-muted text-center mt-3">
            <small>
                <i class="bi bi-check-circle-fill text-success me-1"></i>
                Total <strong>{{ $aspirasis->count() }}</strong> aspirasi telah diproses
            </small>
        </div>
    @endif
</div>
@endsection
