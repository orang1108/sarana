@extends('layouts.admin')

@section('title', 'Edit Aspirasi')

@section('extra-css')
    <style>
        .main-card {
            background: white;
            border-radius: 18px;
            box-shadow: 0 15px 35px rgba(124, 58, 237, .25);
            padding: 2.5rem;
            max-width: 900px;
            margin: 0 auto;
        }

        .page-title {
            font-weight: 700;
            color: #7c3aed;
            margin-bottom: 2rem;
        }

        .info-box {
            background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
            border-left: 4px solid #7c3aed;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 2rem;
        }

        .info-label {
            font-weight: 600;
            color: #7c3aed;
            margin-bottom: 0.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #7c3aed;
        }

        .form-control,
        .form-select {
            border-radius: 10px;
            border: 1px solid #e9d5ff;
        }

        .form-control:focus,
        .form-select:focus {
            border-color: #7c3aed;
            box-shadow: 0 0 0 .2rem rgba(124, 58, 237, .25);
        }

        .btn-gradient {
            background: linear-gradient(135deg, #a78bfa, #7c3aed);
            color: white;
            border: none;
            border-radius: 10px;
            padding: 12px 0;
            font-weight: 600;
        }

        .btn-gradient:hover {
            opacity: .95;
            color: white;
        }

        .btn-danger {
            border-radius: 10px;
            font-weight: 600;
        }

        .btn-back {
            background: #6c757d;
            color: white;
            border: none;
            border-radius: 10px;
            padding: 10px 24px;
            font-weight: 600;
        }

        .btn-back:hover {
            background: #5a6268;
            color: white;
        }
    </style>
@endsection

@section('content')
    <div class="main-card">
        <h3 class="page-title text-center">
            <i class="bi bi-pencil-square me-2"></i>Proses Aspirasi
        </h3>

        {{-- INFO ASPIRASI --}}
        <div class="info-box">
            <h5 class="fw-bold mb-3" style="color: #7c3aed;">
                <i class="bi bi-info-circle me-2"></i>Detail Aspirasi
            </h5>

            <div class="row">
                <div class="col-md-6">
                    <p class="mb-2">
                        <span class="info-label">Pelapor:</span><br>
                        {{ $aspirasi->pelapor }}
                    </p>
                    <p class="mb-2">
                        <span class="info-label">NIS:</span><br>
                        {{ $aspirasi->nis }}
                    </p>
                    <p class="mb-0">
                        <span class="info-label">Kategori:</span><br>
                        {{ $aspirasi->kategori->nama ?? '-' }}
                    </p>
                </div>
                <div class="col-md-6">
                    <p class="mb-2">
                        <span class="info-label">Lokasi:</span><br>
                        {{ $aspirasi->lokasi }}
                    </p>
                    <p class="mb-0">
                        <span class="info-label">Tanggal:</span><br>
                        {{ $aspirasi->created_at->format('d M Y, H:i') }} WIB
                    </p>
                </div>
            </div>

            <hr>

            <p class="mb-0">
                <span class="info-label">Keterangan:</span><br>
                {{ $aspirasi->keterangan }}
            </p>
        </div>

        {{-- FORM FEEDBACK --}}
        <form method="POST" action="{{ route('admin.aspirasi.storeFeedback', $aspirasi->id) }}">
            @csrf

            <div class="mb-3">
                <label class="form-label">
                    <i class="bi bi-flag me-1"></i>Status
                </label>
                <select name="status" class="form-select" required>
                    <option value="pending" {{ $aspirasi->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="proses" {{ $aspirasi->status == 'proses' ? 'selected' : '' }}>Proses</option>
                    <option value="selesai" {{ $aspirasi->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                </select>
            </div>

            <div class="mb-4">
                <label class="form-label">
                    <i class="bi bi-chat-left-text me-1"></i>Feedback untuk Siswa
                </label>
                <textarea name="feedback" class="form-control" rows="5" placeholder="Tulis feedback atau tanggapan untuk siswa..."
                    required>{{ $aspirasi->feedback }}</textarea>
            </div>

            <button type="submit" class="btn btn-gradient w-100 mb-3">
                <i class="bi bi-save me-2"></i>Simpan Feedback
            </button>
        </form>

        {{-- TOMBOL HAPUS & KEMBALI --}}
        {{-- TOMBOL HAPUS & KEMBALI --}}
        <div class="row g-3">
            <div class="col-md-6">
                <form method="POST" action="{{ route('admin.aspirasi.destroy', $aspirasi->id) }}"
                    onsubmit="return confirm('Yakin ingin menghapus aspirasi ini?')">
                    @csrf
                    @method('DELETE')
                    <button type="submit" class="btn btn-danger w-100">
                        <i class="bi bi-trash me-2"></i>Hapus Aspirasi
                    </button>
                </form>
            </div>
            <div class="col-md-6">
                <a href="{{ route('admin.aspirasi.index') }}" class="btn btn-back w-100">
                    <i class="bi bi-arrow-left me-2"></i>Kembali ke Daftar
                </a>
            </div>
        </div>
    </div>
@endsection
