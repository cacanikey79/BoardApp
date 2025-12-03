@extends('templates.app')

@section('content')
<div class="container mt-5">
    <h2>Edit Tugas</h2>
    <form action="{{ route('tasks.update', $task->id) }}" method="POST">
        @csrf @method('PUT')
        <div class="mb-3">
            <label>Judul Tugas</label>
            <input type="text" name="title" value="{{ $task->title }}" class="form-control" required>
        </div>
        <button class="btn btn-primary">Simpan</button>
        <a href="{{ route('home') }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection
