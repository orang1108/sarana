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


    @if($aspirasis->isEmpty())
        <div class="text-center py-5 text-muted">
            <i class="bi bi-inbox" style="font-size: 4rem; opacity: 0.3;"></i>
            <h5 class="mt-3">Belum ada aspirasi yang diberi feedback</h5>
        </div>
    @else

    {{-- FILTER TANGGAL HISTORI --}}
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

            <a href="{{ route('admin.aspirasi.histori') }}"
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
                   <tbody>
                            @foreach($aspirasis as $index => $asp)
                            <tr>
                                {{-- No --}}
                                <td class="text-center fw-bold">{{ $index + 1 }}</td>

                                {{-- Pelapor --}}
                                <td>{{ $asp->siswa->user->name ?? $asp->pelapor }}</td>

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
                                    <small>{{ Str::limit($asp->keterangan, 40) }}</small>
                                </td>

                                {{-- Status --}}
                                <td class="text-center">
                                    <span class="badge bg-success">
                                        <i class="bi bi-check-circle me-1"></i> Selesai
                                    </span>
                                </td>

                                {{-- ✅ FEEDBACK (INI YANG BARU & BENAR) --}}
                                <td>
                                    @if($asp->feedback)
                                        <span class="badge bg-success">
                                            <i class="bi bi-check-circle me-1"></i> Sudah Feedback
                                        </span>
                                        <div class="small text-primary mt-1">
                                            {{ $asp->feedback }}
                                        </div>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="bi bi-clock me-1"></i> Belum Feedback
                                        </span>
                                    @endif
                                </td>

                                {{-- Tanggal --}}
                                <td class="text-center">
                                    <small>
                                        {{ $asp->updated_at->format('d/m/Y') }}<br>
                                        <span class="text-muted">{{ $asp->updated_at->format('H:i') }}</span>
                                    </small>
                                </td>
                            </tr>
                            @endforeach
                            </tbody>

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
