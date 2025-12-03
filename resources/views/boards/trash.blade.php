@extends('templates.app')

@section('content')
<style>
body {
    background: linear-gradient(135deg, #fceabb 0%, #f8b195 50%, #cfd9df 100%);
    min-height: 100vh;
    font-family: 'Poppins', sans-serif;
}
.container { padding: 50px; }
.header-actions {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 30px;
}
.header-actions h2 { font-weight: 700; color: #333; }
.back-btn {
    background: transparent;
    border: none;
    color: #333;
    font-weight: 600;
    display: flex;
    align-items: center;
    text-decoration: none;
}
.back-btn:hover { color: #6c63ff; transform: translateX(-3px); }
.table img { width: 80px; border-radius: 8px; }
</style>

<div class="container">
    <div class="header-actions">
        <a href="{{ route('boards.index') }}" class="back-btn">← Kembali ke Board</a>
        <h2>🗑 Trash Board</h2>
    </div>

    @if(session('success'))
        <div class="alert alert-success shadow-sm rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm rounded">{{ session('error') }}</div>
    @endif

    <table class="table table-bordered table-striped mt-4">
        <thead>
            <tr>
                <th>#</th>
                <th>Judul Board</th>
                <th>Pemilik</th>
                <th>Jumlah Task</th>
                <th>Tanggal Dihapus</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($boardsTrash as $board)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>{{ $board->title }}</td>
                    <td>{{ $board->owner?->name ?? '-' }}</td>
                    <td>{{ $board->tasks->count() }}</td>
                    <td>{{ $board->deleted_at->format('d M Y H:i') }}</td>
                    <td class="d-flex gap-2">
                        {{-- Restore --}}
                        <form action="{{ route('boards.restore', $board->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success btn-sm">Kembalikan</button>
                        </form>

                        {{-- Hapus Permanen --}}
                        <form action="{{ route('boards.delete_permanent', $board->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus board ini secara permanen?')">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm">Hapus Permanen</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="text-center text-muted">Tidak ada board di Trash.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
