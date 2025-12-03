@extends('templates.app')

@section('content')
<style>
body {
    background: linear-gradient(135deg, #fceabb, #f8b195, #cfd9df);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}
.edit-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    padding: 40px;
    max-width: 600px;
    margin: 60px auto;
    transition: transform 0.3s ease;
}
.edit-card:hover {
    transform: translateY(-5px);
}
.btn-save {
    background: linear-gradient(90deg, #a8edea 0%, #fed6e3 100%);
    border: none;
    border-radius: 30px;
    font-weight: 600;
    color: #333;
    padding: 10px 20px;
    transition: all 0.3s ease;
}
.btn-save:hover {
    transform: scale(1.05);
}
.avatar-preview {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-top: 10px;
}
</style>

<div class="container">
    <div class="edit-card">
        <h3 class="mb-4 text-center">✏️ Edit Profil</h3>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Form Edit --}}
        <form action="{{ route('profile.update') }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label class="form-label">Nama Lengkap</label>
                <input type="text" name="name" class="form-control"
                       value="{{ Auth::user()->name }}" placeholder="Masukkan nama lengkap" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" class="form-control"
                       value="{{ Auth::user()->email }}" placeholder="Masukkan email" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Password Baru <small class="text-muted">(opsional)</small></label>
                <input type="password" name="password" class="form-control"
                       placeholder="Isi jika ingin mengganti password">
            </div>

            <div class="mb-3">
                <label class="form-label">Foto Profil</label>
                <input type="file" name="avatar" class="form-control">
                @if(Auth::user()->avatar)
                    <img src="{{ asset('storage/' . Auth::user()->avatar) }}"
                         alt="avatar" class="avatar-preview">
                @endif
            </div>

            <button type="submit" class="btn btn-save w-100 mt-2">💾 Simpan Perubahan</button>

            <div class="text-center mt-3">
                <a href="{{ route('boards.index') }}" class="text-decoration-none text-muted">← Kembali ke Daftar Board</a>
            </div>
        </form>
    </div>
</div>
@endsection
