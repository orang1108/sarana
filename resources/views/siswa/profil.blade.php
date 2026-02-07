@extends('layouts.siswa')

@section('title', 'Profil Saya')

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
        text-align: center;
        margin-bottom: 2rem;
    }

    .profile-header {
        text-align: center;
        padding: 2rem;
        background: linear-gradient(135deg, #f3e8ff, #e9d5ff);
        border-radius: 16px;
        margin-bottom: 2rem;
        position: relative;
    }

    .profile-avatar-large {
        width: 150px;
        height: 150px;
        border-radius: 50%;
        border: 5px solid #7c3aed;
        object-fit: cover;
        margin-bottom: 1rem;
        cursor: pointer;
        transition: 0.3s;
    }

    .profile-avatar-large:hover {
        transform: scale(1.05);
        box-shadow: 0 10px 25px rgba(124, 58, 237, .3);
    }

    .upload-overlay {
        position: absolute;
        top: 50%;
        left: 50%;
        transform: translate(-50%, -50%);
        background: rgba(0,0,0,0.5);
        width: 150px;
        height: 150px;
        border-radius: 50%;
        display: none;
        align-items: center;
        justify-content: center;
        color: white;
        cursor: pointer;
    }

    .profile-avatar-large:hover + .upload-overlay,
    .upload-overlay:hover {
        display: flex;
    }

    .form-label {
        font-weight: 600;
        color: #7c3aed;
        margin-bottom: 0.5rem;
    }

    .form-control {
        border-radius: 10px;
        border: 1px solid #e9d5ff;
        padding: 0.75rem;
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
        padding: 12px 30px;
        font-weight: 600;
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
        <i class="bi bi-person-circle me-2"></i>Profil Saya
    </h3>

    @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
            <i class="bi bi-check-circle me-2"></i>
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if(session('error'))
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            {{ session('error') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-dismissible fade show">
            <i class="bi bi-exclamation-circle me-2"></i>
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    @endif

    {{-- FORM UPDATE PROFIL --}}
    <form method="POST" action="{{ route('siswa.profil.update') }}" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        {{-- PROFILE HEADER --}}
        <div class="profile-header">
            <div class="position-relative d-inline-block">
                @php
                    $fotoUrl = $siswa && $siswa->foto
                        ? asset('storage/' . $siswa->foto)
                        : 'https://ui-avatars.com/api/?name=' . urlencode(auth()->user()->name) . '&size=300&background=7c3aed&color=fff';
                @endphp

                <img src="{{ $fotoUrl }}"
                    alt="Profile"
                    class="profile-avatar-large"
                    id="preview-foto"
                    onclick="document.getElementById('foto-input').click()">

                <div class="upload-overlay" onclick="document.getElementById('foto-input').click()">
                    <div class="text-center">
                        <i class="bi bi-camera-fill" style="font-size: 2rem;"></i>
                        <p class="mb-0 mt-2">Ganti Foto</p>
                    </div>
                </div>
            </div>

            <h5 class="fw-bold mb-1 mt-3" style="color: #7c3aed;">{{ auth()->user()->name }}</h5>
            <p class="text-muted mb-0">
                <i class="bi bi-person-badge me-1"></i>Siswa
                @if($siswa && $siswa->kelas)
                    - {{ $siswa->kelas }}
                @endif
            </p>
            <small class="text-muted">Klik foto untuk menggantinya</small>

            {{-- Upload Foto (Hidden) --}}
            <input type="file"
                id="foto-input"
                name="foto"
                accept="image/jpeg,image/png,image/jpg,image/gif"
                style="display: none"
                onchange="previewImage(event)">
        </div>

        <h5 class="fw-bold mb-3" style="color: #7c3aed;">
            <i class="bi bi-person-lines-fill me-2"></i>Informasi Pribadi
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-person-fill me-1"></i>Nama Lengkap
                </label>
                <input type="text"
                    name="nama"
                    class="form-control"
                    value="{{ old('nama', $siswa->nama ?? auth()->user()->name) }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-card-text me-1"></i>NIS
                </label>
                <input type="text"
                    name="nis"
                    class="form-control"
                    value="{{ old('nis', $siswa->nis ?? '') }}"
                    required>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-book me-1"></i>Kelas
                </label>
                <input type="text"
                    name="kelas"
                    class="form-control"
                    value="{{ old('kelas', $siswa->kelas ?? '') }}"
                    placeholder="Contoh: XI RPL 1">
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-telephone me-1"></i>No. Telepon
                </label>
                <input type="text"
                    name="no_telp"
                    class="form-control"
                    value="{{ old('no_telp', $siswa->no_telp ?? '') }}"
                    placeholder="Contoh: 08123456789">
            </div>

            <div class="col-12">
                <label class="form-label">
                    <i class="bi bi-geo-alt me-1"></i>Alamat
                </label>
                <textarea name="alamat"
                    class="form-control"
                    rows="3"
                    placeholder="Masukkan alamat lengkap">{{ old('alamat', $siswa->alamat ?? '') }}</textarea>
            </div>
        </div>

        <hr class="my-4">

        <h5 class="fw-bold mb-3" style="color: #7c3aed;">
            <i class="bi bi-shield-lock me-2"></i>Ubah Password (Opsional)
        </h5>

        <div class="row g-3">
            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-key me-1"></i>Password Baru
                </label>
                <input type="password"
                    name="password"
                    class="form-control"
                    placeholder="Kosongkan jika tidak ingin mengubah">
                <small class="text-muted">Minimal 6 karakter</small>
            </div>

            <div class="col-md-6">
                <label class="form-label">
                    <i class="bi bi-key-fill me-1"></i>Konfirmasi Password
                </label>
                <input type="password"
                    name="password_confirmation"
                    class="form-control"
                    placeholder="Ulangi password baru">
            </div>
        </div>

        <div class="text-center mt-4">
            <button type="submit" class="btn btn-gradient">
                <i class="bi bi-save me-2"></i>Simpan Perubahan
            </button>
        </div>
    </form>
</div>
@endsection

@section('extra-js')
<script>
function previewImage(event) {
    const file = event.target.files[0];
    if (file) {
        // Validasi ukuran file (max 2MB)
        if (file.size > 2048000) {
            alert('Ukuran file terlalu besar! Maksimal 2MB');
            event.target.value = '';
            return;
        }

        // Validasi tipe file
        const allowedTypes = ['image/jpeg', 'image/png', 'image/jpg', 'image/gif'];
        if (!allowedTypes.includes(file.type)) {
            alert('Tipe file tidak didukung! Gunakan JPEG, PNG, JPG, atau GIF');
            event.target.value = '';
            return;
        }

        // Preview gambar
        const reader = new FileReader();
        reader.onload = function(e) {
            document.getElementById('preview-foto').src = e.target.result;
        }
        reader.readAsDataURL(file);
    }
}
</script>
@endsection
