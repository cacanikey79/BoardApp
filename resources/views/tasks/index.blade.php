@extends('templates.app')

@section('content')

<style>
    body {
        background: linear-gradient(135deg, #f0f2f5, #dfe9f3);
        font-family: 'Segoe UI', sans-serif;
    }

    .board {
        display: flex;
        gap: 24px;
        padding: 30px 0;
        overflow-x: auto;
        scroll-snap-type: x mandatory;
    }

    .column {
        border-radius: 16px;
        min-width: 340px;
        flex: 0 0 auto;
        padding: 20px;
        scroll-snap-align: start;
        transition: all 0.3s ease;
        color: #fff;
        backdrop-filter: blur(8px);
        background: rgba(255, 255, 255, 0.1);
        box-shadow: 0 10px 20px rgba(0,0,0,0.1);
        position: relative;
    }

    .column h3 {
        font-weight: bold;
        margin-bottom: 15px;
        font-size: 1.5rem;
        color: #ffffff;
    }

    .column.todo {
        background: linear-gradient(135deg, #6a11cb, #2575fc);
    }

    .column.inprogress {
        background: linear-gradient(135deg, #ff9a9e, #fad0c4);
    }

    .column.done {
        background: linear-gradient(135deg, #79e9d6, #92fe9d);
        color: #ffffff;
    }

    .card {
        background: #ffffff;
        border-radius: 12px;
        padding: 16px;
        margin-bottom: 12px;
        box-shadow: 0 6px 12px rgba(0,0,0,0.08);
        transition: 0.2s ease-in-out;
        position: relative;
    }

    .card:hover {
        transform: translateY(-4px);
    }

    .card-title {
        font-size: 1rem;
        font-weight: 600;
        color: #343a40;
        margin-bottom: 6px;
    }

    .card-description {
        font-size: 0.875rem;
        color: #6c757d;
    }

    .badge-status {
        font-size: 0.7rem;
        padding: 4px 10px;
        border-radius: 20px;
        position: absolute;
        top: 10px;
        left: 10px;
        background: #e0e0e0;
        color: #333;
        font-weight: bold;
    }

    .action-buttons {
        position: absolute;
        top: 10px;
        right: 10px;
        display: flex;
        gap: 6px;
    }

    .btn-sm {
        padding: 4px 8px;
        font-size: 0.75rem;
    }

    .add-task-form {
        margin-top: auto;
    }

    .btn-add-task {
        width: 100%;
        margin-top: 10px;
        background-color: rgba(255,255,255,0.85);
        color: #333;
        border: none;
        font-weight: bold;
    }

    .btn-add-task:hover {
        background-color: rgba(255,255,255,1);
        color: #000;
    }

    .invite-section {
        background: #ffffff;
        padding: 20px;
        margin-bottom: 30px;
        border-radius: 12px;
        box-shadow: 0 6px 20px rgba(0, 0, 0, 0.05);
        max-width: 500px;
    }

    @media (max-width: 768px) {
        .column {
            min-width: 280px;
        }
    }
</style>

<div class="container mt-4">
    <h2 class="text-center mb-4 fw-bold text-dark">📝 Catatan</h2>

    <!-- Invite Section -->
    <div class="invite-section mx-auto mb-5">
        <h5 class="mb-3">🔗 Undang Teman ke Board</h5>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @elseif(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <form action="{{ route('boards.invite', $board->id) }}" method="POST" class="d-flex gap-2 mb-3">
            @csrf
            <input type="email" name="email" class="form-control" placeholder="Masukkan email teman" required>
            <button class="btn btn-primary">Invite</button>
        </form>

        <h6 class="fw-bold">👥 Anggota:</h6>
        <ul class="mb-0">
            @foreach ($members as $user)
                <li>{{ $user->name }} ({{ $user->email }})</li>
            @endforeach
        </ul>
    </div>

    <!-- Board Columns -->
    <div class="board">
        @php
            $statuses = ['todo' => 'To Do 📝', 'inprogress' => 'In Progress ⏳', 'done' => 'Done ✅'];
        @endphp

        @foreach ($statuses as $statusKey => $statusName)
        <div class="column {{ $statusKey }}">
            <h3>{{ $statusName }}</h3>

            <ul class="list-unstyled">
                @foreach ($tasks->where('status', $statusKey) as $task)
                <li class="card">
                    <span class="badge-status">{{ strtoupper($task->status) }}</span>

                    <div class="action-buttons">
                        <form action="{{ route('tasks.toggle', $task->id) }}" method="POST" class="d-inline">
                            @csrf
                            @method('PATCH')
                            <button type="submit" class="btn btn-sm btn-outline-success" title="Tandai selesai">✔</button>
                        </form>

                        <a href="{{ route('tasks.edit', $task->id) }}" class="btn btn-sm btn-outline-primary" title="Edit">✏️</a>

                        <form action="{{ route('tasks.destroy', $task->id) }}" method="POST" onsubmit="return confirm('Hapus tugas ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">🗑️</button>
                        </form>
                    </div>

                    <div>
                        <div class="card-title">{{ $task->title }}</div>
                        @if($task->description)
                            <div class="card-description">{{ $task->description }}</div>
                        @endif
                    </div>
                </li>
                @endforeach

                @if ($tasks->where('status', $statusKey)->isEmpty())
                    <li class="text-light fst-italic">Belum ada tugas.</li>
                @endif
            </ul>

            <!-- Tambah Task -->
            <form action="{{ route('tasks.store') }}" method="POST" class="add-task-form mt-3">
                @csrf
                <input type="hidden" name="board_id" value="{{ $board->id }}">
                <input type="hidden" name="status" value="{{ $statusKey }}">
                <input type="text" name="title" class="form-control mb-2" placeholder="Judul tugas..." required>
                <textarea name="description" class="form-control mb-2" rows="2" placeholder="Deskripsi (opsional)"></textarea>
                <button class="btn btn-add-task btn-sm" type="submit">+ Tambah tugas</button>
            </form>
        </div>
        @endforeach
    </div>
</div>

@endsection
