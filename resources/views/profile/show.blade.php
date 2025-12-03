@extends('templates.app')

@section('content')
<style>
body {
    background: linear-gradient(135deg, #fceabb, #f8b195, #cfd9df);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}
.profile-card {
    background: #fff;
    border-radius: 20px;
    box-shadow: 0 6px 16px rgba(0,0,0,0.15);
    padding: 40px;
    max-width: 600px;
    margin: 60px auto;
    text-align: center;
}
.profile-card h3 {
    margin-bottom: 20px;
    font-size: 1.8rem;
    font-weight: 700;
    color: #333;
    text-shadow: 0 1px 2px rgba(0,0,0,0.2);
}
.profile-info {
    font-size: 1rem;
    margin-bottom: 15px;
}
.btn-edit {
    background: linear-gradient(90deg, #a8edea 0%, #fed6e3 100%);
    border: none;
    border-radius: 30px;
    font-weight: 600;
    color: #333;
    padding: 10px 20px;
    width: 100%;
    transition: all 0.3s ease;
}
.btn-edit:hover {
    transform: scale(1.05);
}
.avatar {
    width: 100px;
    height: 100px;
    border-radius: 50%;
    object-fit: cover;
    margin-bottom: 15px;
}
.text-back {
    margin-top: 20px;
}
</style>

<div class="container">
    <div class="profile-card">
        {{-- Avatar / Foto Profil --}}
        @if(Auth::user()->avatar)
            <img src="{{ asset('storage/' . Auth::user()->avatar) }}" alt="avatar" class="avatar">
        @else
            <div style="font-size:80px; margin-bottom:15px;">👤</div>
        @endif

        <h3>Profil Saya</h3>

        {{-- Alerts --}}
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        {{-- Informasi User --}}
        <div class="profile-info"><strong>Nama:</strong> {{ Auth::user()->name }}</div>
        <div class="profile-info"><strong>Email:</strong> {{ Auth::user()->email }}</div>

        <div class="mt-4">
            <a href="{{ route('profile.edit') }}" class="btn btn-edit">✏️ Edit Profil</a>
        </div>

        <div class="text-center text-back">
            <a href="{{ route('boards.index') }}" class="text-decoration-none text-muted">← Kembali ke Daftar Board</a>
        </div>
    </div>
</div>
@endsection
