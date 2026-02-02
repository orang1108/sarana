@extends('layouts.siswa')

@section('title', 'Input Aspirasi')

@section('extra-css')
<style>
    .main-card {
        background: white;
        border-radius: 18px;
        box-shadow: 0 15px 35px rgba(124, 58, 237, .25);
        padding: 2.5rem;
        max-width: 800px;
        margin: 0 auto;
    }

    .page-title {
        font-weight: 700;
        color: #7c3aed;
        text-align: center;
        margin-bottom: 2rem;
    }

    .form-label {
        font-weight: 600;
        color: #7c3aed;
        margin-bottom: 0.5rem;
    }

    .form-control, .form-select {
        border-radius: 10px;
        border: 1px solid #e9d5ff;
        padding: 0.75rem;
    }

    .form-control:focus, .form-select:focus {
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
        width: 100%;
    }

    .btn-gradient:hover {
        opacity: .95;
        color: white;
    }
</style>
@endsection

@section('content')
<div class="main-card">
    <h3 class="page-title">
        <i class="bi bi-pencil-square me-2"></i>Input Aspirasi Baru
    </h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    <form method="POST" action="{{ route('siswa.aspirasi.store') }}">
        @csrf


        <div class="mb-3">
            <label class="form-label">Nama Pelapor</label>
            <input
                type="text"
                name="pelapor"
                class="form-control"
                placeholder="Masukkan nama pelapor"
                value="{{ old('pelapor') }}"
                required>
</div>


        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-card-text me-1"></i>NIS
            </label>
            <input type="text"
                name="nis"
                class="form-control"
                placeholder="Masukkan NIS Anda"
                required>
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-tag me-1"></i>Kategori
            </label>
            <select name="kategori_id" class="form-select" required>
                <option value="">-- Pilih Kategori --</option>
                @foreach($kategoris as $kategori)
                    <option value="{{ $kategori->id }}">{{ $kategori->nama }}</option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">
                <i class="bi bi-geo-alt me-1"></i>Lokasi
            </label>
            <input type="text"
                name="lokasi"
                class="form-control"
                placeholder="Contoh: Lantai 2, Ruang Kelas XI RPL"
                maxlength="50"
                required>
        </div>

        <div class="mb-4">
            <label class="form-label">
                <i class="bi bi-chat-left-text me-1"></i>Keterangan
            </label>
            <textarea name="keterangan"
                class="form-control"
                rows="5"
                placeholder="Jelaskan keluhan atau saran Anda dengan detail..."
                required></textarea>
        </div>

        <button type="submit" class="btn btn-gradient">
            <i class="bi bi-send me-2"></i>Kirim Aspirasi
        </button>
    </form>
</div>
@endsection
