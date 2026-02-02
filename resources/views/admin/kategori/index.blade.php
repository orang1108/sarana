@extends('layouts.admin')

@section('title', 'Kelola Kategori')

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

    .form-control {
        border-radius: 10px;
        border: 1px solid #e9d5ff;
    }

    .form-control:focus {
        border-color: #7c3aed;
        box-shadow: 0 0 0 .2rem rgba(124, 58, 237, .25);
    }

    .btn-gradient {
        background: linear-gradient(135deg, #a78bfa, #7c3aed);
        color: white;
        border: none;
        border-radius: 10px;
        padding: 10px 20px;
        font-weight: 600;
    }

    .btn-gradient:hover {
        opacity: .95;
        color: white;
    }

    .kategori-item {
        background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
        border-left: 4px solid #7c3aed;
        padding: 1rem;
        border-radius: 10px;
        margin-bottom: 0.75rem;
        transition: 0.2s;
    }

    .kategori-item:hover {
        transform: translateX(5px);
        box-shadow: 0 5px 15px rgba(124, 58, 237, .2);
    }
</style>
@endsection

@section('content')
<div class="main-card">
    <h3 class="page-title text-center">
        <i class="bi bi-tags me-2"></i>Kelola Kategori Aspirasi
    </h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FORM TAMBAH --}}
    <div class="card border-0 bg-light p-4 mb-4">
        <h5 class="fw-bold mb-3" style="color: #7c3aed;">
            <i class="bi bi-plus-circle me-2"></i>Tambah Kategori Baru
        </h5>
        <form method="POST" action="{{ route('admin.kategori.store') }}" class="row g-3">
            @csrf
            <div class="col-md-9">
                <input type="text"
                    name="nama"
                    class="form-control"
                    placeholder="Contoh: Kebersihan, Keamanan, Sarana Prasarana..."
                    required>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-gradient w-100">
                    <i class="bi bi-plus-lg me-1"></i> Tambah
                </button>
            </div>
        </form>
    </div>

    {{-- LIST KATEGORI --}}
    <h5 class="fw-bold mb-3" style="color: #7c3aed;">
        <i class="bi bi-list-ul me-2"></i>Daftar Kategori
    </h5>

    @if($kategoris->isEmpty())
        <div class="text-center text-muted py-4">
            <i class="bi bi-inbox" style="font-size: 3rem; opacity: 0.3;"></i>
            <p class="mt-2">Belum ada kategori</p>
        </div>
    @else
        @foreach($kategoris as $kategori)
            <div class="kategori-item d-flex justify-content-between align-items-center">
    <div class="d-flex align-items-center">
        <i class="bi bi-tag-fill text-primary me-3" style="font-size: 1.5rem;"></i>
        <strong>{{ $kategori->nama }}</strong>
    </div>

    <div class="d-flex align-items-center gap-2">
        <span class="badge bg-primary rounded-pill">
            ID: {{ $kategori->id }}
        </span>

        {{-- TOMBOL HAPUS --}}
        <form action="{{ route('admin.kategori.destroy', $kategori->id) }}"
              method="POST"
              onsubmit="return confirm('Yakin ingin menghapus kategori ini?')">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger">
                <i class="bi bi-trash"></i>
            </button>
        </form>
    </div>
</div>
@if(session('error'))
    <div class="alert alert-danger alert-dismissible fade show">
        <i class="bi bi-exclamation-circle me-2"></i>
        {{ session('error') }}
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
@endif


        @endforeach
    @endif
</div>
@endsection
