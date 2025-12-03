@extends('templates.app')

@section('content')
<style>
body {
    background: linear-gradient(135deg, #fceabb, #f8b195, #cfd9df);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}

.container {
    padding: 40px;
}

/* Back button */
.btn-outline-secondary {
    border-radius: 30px;
    font-weight: 500;
    transition: 0.3s ease;
}
.btn-outline-secondary:hover {
    background-color: #fff3cd;
    transform: translateY(-2px);
}

/* Header */
h2 {
    font-weight: 700;
    color: #333;
    margin-bottom: 20px;
}

/* Invite card */
.card {
    border: none;
    border-radius: 16px;
    background: #ffffffd9;
    box-shadow: 0 4px 12px rgba(0,0,0,0.1);
    transition: transform 0.3s ease;
}
.card:hover {
    transform: translateY(-3px);
}
.card h5 {
    font-weight: 600;
    color: #444;
}
.card h6 {
    color: #666;
}
.list-group-item {
    border: none;
    background: transparent;
    padding-left: 0;
}

/* Columns */
h5 {
    font-weight: 600;
    color: #333;
    margin-bottom: 12px;
}
.card.h-100 {
    background: #fffefc;
}
.badge {
    font-size: 0.75rem;
    border-radius: 6px;
}
ul.list-unstyled li {
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 2px 6px rgba(0,0,0,0.1);
    transition: transform 0.2s ease;
}
ul.list-unstyled li:hover {
    transform: scale(1.02);
}
ul.list-unstyled li strong {
    font-weight: 600;
}

/* Add task button */
.btn-outline-primary {
    border-radius: 20px;
    font-weight: 500;
    transition: all 0.2s ease;
}
.btn-outline-primary:hover {
    background: #6c63ff;
    color: #fff;
    transform: scale(1.05);
}

/* Collapse form */
.collapse form {
    background: #fafafa;
    border-radius: 10px;
    padding: 12px;
    box-shadow: inset 0 1px 4px rgba(0,0,0,0.1);
}
textarea, input[type="text"] {
    border-radius: 8px;
}
.btn-primary {
    background: #6c63ff;
    border: none;
    font-weight: 600;
    border-radius: 10px;
    transition: 0.3s ease;
}
.btn-primary:hover {
    background: #5a54e8;
    transform: translateY(-1px);
}

/* Task action buttons */
.d-flex.gap-1 .btn {
    border-radius: 8px;
    transition: 0.2s ease;
}
.d-flex.gap-1 .btn:hover {
    transform: scale(1.1);
}
</style>

<div class="container py-5">

    <!-- Back button -->
    <div class="mb-3">
        <a href="{{ route('boards.index') }}" class="btn btn-outline-secondary">← Kembali ke Daftar Board</a>
    </div>

    <!-- Alerts -->
    @if(session('success'))
        <div class="alert alert-success shadow-sm rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm rounded">{{ session('error') }}</div>
    @endif

    <!-- Board Title with Edit Form -->
    <div class="mb-4 text-center">
        <h2>📝 Board: <span id="boardTitleDisplay">{{ $board->title }}</span></h2>

        <!-- Edit Title Form -->
        <form action="{{ route('boards.updateTitle', $board->id) }}" method="POST" class="mt-2 d-flex justify-content-center gap-2">
            @csrf
            <input type="text" name="title" value="{{ $board->title }}" class="form-control form-control-sm" style="max-width: 300px;" required>
            <button type="submit" class="btn btn-primary btn-sm">Update</button>
        </form>
    </div>

    <!-- Invite Section -->
    <div class="card mb-4 p-4 shadow-sm">
        <h5>🤝 Invite Teman ke Board</h5>
        <form action="{{ route('boards.invite', $board->id) }}" method="POST" class="row g-2 mb-3">
            @csrf
            <div class="col-md-8">
                <input type="email" name="email" class="form-control" placeholder="Masukkan email teman">
            </div>
            <div class="col-md-4">
                <button type="submit" class="btn btn-primary w-100">Invite</button>
            </div>
        </form>

        <h6>👥 Anggota Board:</h6>
        <ul class="list-group list-group-flush">
            @forelse($members ?? collect() as $user)
                <li class="list-group-item">{{ $user->name }} ({{ $user->email }})</li>
            @empty
                <li class="text-muted">Belum ada anggota lain.</li>
            @endforelse
        </ul>
    </div>

    <!-- Board Columns -->
    <div class="row g-4">
        @php $statuses = ['todo'=>'To Do','inprogress'=>'In Progress','done'=>'Done']; @endphp
        @foreach($statuses as $statusKey => $statusName)
        <div class="col-md-4">
            <div class="card h-100 p-3 shadow-sm">
                <h5 class="text-center">{{ $statusName }}</h5>
                <ul class="list-unstyled mb-3">
                    @foreach(($tasks ?? collect())->where('status',$statusKey) as $task)
                    <li class="card p-3 mb-2">
                        <span class="badge bg-{{ $statusKey=='todo'?'info':($statusKey=='inprogress'?'warning':'success') }} text-dark mb-1">{{ $statusName }}</span>
                        <strong>{{ $task->title }}</strong>
                        @if($task->description)
                            <div class="text-muted small mt-1">{{ $task->description }}</div>
                        @endif

                        <div class="mt-2 d-flex gap-1">
                            <form action="{{ route('tasks.toggle',$task->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit" class="btn btn-sm btn-outline-success" title="Selesai">✔</button>
                            </form>
                            <a href="{{ route('tasks.edit',$task->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">✏️</a>
                            <form action="{{ route('tasks.destroy',$task->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">🗑️</button>
                            </form>
                        </div>
                    </li>
                    @endforeach
                </ul>

                <!-- Add Task Form -->
                <button class="btn btn-outline-primary w-100 mb-2" type="button" data-bs-toggle="collapse" data-bs-target="#addTaskForm{{ $statusKey }}">
                    + Tambah Tugas
                </button>
                <div class="collapse" id="addTaskForm{{ $statusKey }}">
                    <form action="{{ route('tasks.store') }}" method="POST" class="mt-2">
                        @csrf
                        <input type="hidden" name="board_id" value="{{ $board->id }}">
                        <input type="hidden" name="status" value="{{ $statusKey }}">
                        <div class="mb-2">
                            <input type="text" name="title" class="form-control" placeholder="Judul tugas" required>
                        </div>
                        <div class="mb-2">
                            <textarea name="description" class="form-control" placeholder="Deskripsi (opsional)"></textarea>
                        </div>
                        <button type="submit" class="btn btn-primary w-100">Simpan</button>
                    </form>
                </div>

            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
