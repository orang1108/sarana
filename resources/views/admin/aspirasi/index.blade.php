@extends('layouts.admin')

@section('title', 'Aspirasi Masuk')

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

    .table {
        border-radius: 10px;
        overflow: hidden;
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

    .btn-gradient {
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        color: white;
        border: none;
        border-radius: 8px;
        padding: 6px 12px;
        font-size: 0.875rem;
    }

    .btn-gradient:hover {
        opacity: .9;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="main-card">

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($aspirasis->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-check-circle" style="font-size: 4rem; opacity: 0.3;"></i>
            <h5 class="mt-3">Semua aspirasi sudah diberi feedback</h5>
        </div>
    @else

    {{-- FILTER ASPIRASI MASUK --}}
<form method="GET" class="mb-4">
    <div class="row g-3 align-items-end">
        <div class="col-md-4">
            <label class="fw-semibold text-purple">Tanggal Mulai</label>
            <input type="date"
                   name="tanggal_mulai"
                   value="{{ request('tanggal_mulai') }}"
                   class="form-control shadow-sm"
                   style="border-radius:14px; border:1px solid #c4b5fd;">
        </div>

        <div class="col-md-4 d-flex gap-2">
            <button class="btn btn-primary px-4" style="border-radius:14px;">
                <i class="bi bi-funnel-fill me-1"></i> Filter
            </button>

            <a href="{{ route('admin.aspirasi.index') }}"
               class="btn btn-secondary px-4"
               style="border-radius:14px;">
                Reset
            </a>
        </div>
    </div>
</form>

        <div class="table-responsive">
            <table class="table table-hover align-middle">
                <thead>
                    <tr class="text-center">
                        <th style="width: 5%">No</th>
                        <th style="width: 10%">Pelapor</th>
                        <th style="width: 8%">NIS</th>
                        <th style="width: 10%">Kategori</th>
                        <th style="width: 10%">Lokasi</th>
                        <th style="width: 25%">Keterangan</th>
                        <th style="width: 10%">Tanggal</th>
                        <th style="width: 10%">Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($aspirasis as $index => $asp)
          <tr>
                <td class="text-center fw-bold">{{ $index + 1 }}</td>

                {{-- Pelapor --}}
                <td>{{ $asp->pelapor }}</td>

                {{-- NIS --}}
                <td class="text-center">{{ $asp->nis }}</td>

                {{-- Kategori --}}
                <td class="text-center">
                    <span class="badge bg-info text-white">
                        {{ $asp->kategori->nama ?? '-' }}
                    </span>
                </td>

                {{-- Lokasi --}}
                <td>{{ $asp->lokasi }}</td>

                {{-- Keterangan --}}
                <td>
                    <small>{{ Str::limit($asp->keterangan, 50) }}</small>
                </td>

                {{-- Tanggal --}}
                <td class="text-center">
                    <small>{{ $asp->created_at->format('d/m/Y') }}</small>
                </td>

                {{-- Aksi --}}
                <td class="text-center">
                    <a href="{{ route('admin.aspirasi.edit', $asp->id) }}"
                    class="btn btn-gradient btn-sm">
                        <i class="bi bi-pencil me-1"></i>Proses
                    </a>
                </td>
            </tr>

                    @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
