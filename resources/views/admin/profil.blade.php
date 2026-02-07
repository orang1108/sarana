@extends('layouts.admin')

@section('title', 'Profil Admin')
@section('page-title', 'Profil Saya')

@section('extra-css')
<style>
.main-card {
    background: #b97ceb;
    border-radius: 18px;
    box-shadow: 0 15px 35px rgba(124,58,237,.25);
    padding: 2.5rem;
    max-width: 900px;
    margin: 0 auto;
}

/* ===== PROFILE HEADER ===== */
.profile-header {
    text-align: center;
    padding: 2.5rem 2rem;
    background: linear-gradient(135deg,#ede9fe,#f5f3ff);
    border-radius: 16px;
    margin-bottom: 2.5rem;
}

.profile-avatar-large {
    width: 140px;
    height: 140px;
    border-radius: 50%;
    border: 4px solid #7c3aed;
    object-fit: cover;
    cursor: pointer;
    transition: .3s;
}

.profile-avatar-large:hover {
    transform: scale(1.05);
    box-shadow: 0 12px 30px rgba(124,58,237,.35);
}

.upload-overlay {
    position: absolute;
    inset: 0;
    background: rgba(233, 223, 236, 0.45);
    border-radius: 50%;
    display: flex;
    align-items: center;
    justify-content: center;
    opacity: 0;
    transition: .3s;
    color: #fff;
    cursor: pointer;
}

.position-relative:hover .upload-overlay {
    opacity: 1;
}

/* ===== FORM ===== */
.form-label {
    font-weight: 600;
    color: #6d28d9;
}

.form-control {
    border-radius: 12px;
    padding: .75rem 1rem;
}

.form-control:focus {
    border-color: #7c3aed;
    box-shadow: 0 0 0 3px rgba(124,58,237,.15);
}

.bg-soft {
    background: #f9fafb;
    border-radius: 14px;
    padding: 1.5rem;
}

.btn-gradient {
    background: linear-gradient(135deg,#8b5cf6,#7c3aed);
    color: #fff;
    border: none;
    padding: 14px 42px;
    border-radius: 999px;
    font-weight: 600;
    box-shadow: 0 10px 25px rgba(124,58,237,.35);
}

.btn-gradient:hover {
    transform: translateY(-1px);
}

.badge-purple {
    background: #7c3aed;
    padding: 6px 14px;
    border-radius: 999px;
    font-weight: 500;
}

#preview-foto {
    display: block;
}
</style>
@endsection

@section('content')
<div class="main-card">

{{-- ALERT --}}
@if(session('success'))
<div class="alert alert-success alert-dismissible fade show">
    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

@if($errors->any())
<div class="alert alert-danger alert-dismissible fade show">
    <ul class="mb-0">
        @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
        @endforeach
    </ul>
    <button class="btn-close" data-bs-dismiss="alert"></button>
</div>
@endif

<form method="POST" action="{{ route('admin.profil.update') }}" enctype="multipart/form-data" id="profileForm">
@csrf
@method('PUT')

{{-- ===== PROFILE HEADER ===== --}}
@php
$currentFoto = $admin->foto
    ? asset('storage/'.$admin->foto)
    : 'https://ui-avatars.com/api/?name='.urlencode($admin->name).'&size=300&background=7c3aed&color=fff';
@endphp

<div class="profile-header">
    <div class="position-relative d-inline-block">
        <img src="{{ $currentFoto }}" class="profile-avatar-large" id="preview-foto"
             onclick="document.getElementById('foto-input').click()">

        <div class="upload-overlay" onclick="document.getElementById('foto-input').click()">
            <div class="text-center">
                <i class="bi bi-camera-fill fs-3"></i>
                <div class="small mt-1">Ganti Foto</div>
            </div>
        </div>
    </div>

    <h5 class="fw-bold mt-3 mb-1">{{ $admin->name }}</h5>
    <span class="badge badge-purple">Administrator</span>
    <p class="text-muted mt-2 mb-0">{{ $admin->email }}</p>

    <input type="file" name="foto" id="foto-input" hidden
           accept="image/*" onchange="previewAndShowFileName(event)">
    <small id="file-name" class="text-muted d-block mt-2"></small>
</div>

{{-- ===== INFORMASI AKUN ===== --}}
<h5 class="fw-bold mb-3 text-purple">
    <i class="bi bi-person-lines-fill me-2"></i>Informasi Akun
</h5>

<div class="row g-3">
    <div class="col-md-6">
        <label class="form-label">Nama Lengkap</label>
        <input type="text" name="name" class="form-control"
               value="{{ old('name',$admin->name) }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">Email</label>
        <input type="email" name="email" class="form-control"
               value="{{ old('email',$admin->email) }}" required>
    </div>

    <div class="col-md-6">
        <label class="form-label">No. Telepon</label>
        <input type="text" name="no_telp" class="form-control"
               value="{{ old('no_telp',$admin->no_telp) }}">
    </div>

    <div class="col-md-6">
        <label class="form-label">Role</label>
        <input type="text" class="form-control" value="Administrator" readonly>
    </div>
</div>

<hr class="my-4">

{{-- ===== PASSWORD ===== --}}
<h5 class="fw-bold mb-3">
    <i class="bi bi-shield-lock me-2"></i>Ubah Password (Opsional)
</h5>

<div class="bg-soft">
    <div class="row g-3">
        <div class="col-md-6">
            <label class="form-label">Password Baru</label>
            <input type="password" name="password" class="form-control"
                   placeholder="Kosongkan jika tidak diubah">
        </div>

        <div class="col-md-6">
            <label class="form-label">Konfirmasi Password</label>
            <input type="password" name="password_confirmation"
                   class="form-control">
        </div>
    </div>
</div>

<div class="text-center mt-4">
    <button class="btn btn-gradient" id="btnSave">
        <i class="bi bi-save me-2"></i>Simpan Perubahan
    </button>
</div>

</form>
</div>
@endsection

@section('extra-js')
<script>
function previewAndShowFileName(e){
    const file = e.target.files[0];
    if(!file) return;

    if(file.size > 2048000){
        alert('Maksimal 2MB');
        e.target.value='';
        return;
    }

    document.getElementById('file-name').innerText = '📷 ' + file.name;

    const reader = new FileReader();
    reader.onload = () => {
        document.getElementById('preview-foto').src = reader.result;
    };
    reader.readAsDataURL(file);
}
</script>
@endsection
