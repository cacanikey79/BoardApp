@extends('templates.app')

@section('content')
<div class="container mt-5">

    {{-- Alert --}}
    @if (session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif
    @if (session('failed'))
        <div class="alert alert-danger">{{ session('failed') }}</div>
    @endif

    {{-- Tombol Kembali --}}
    <div class="d-flex justify-content-end mb-3">
        <a href="{{ route('boards.index') }}" class="btn btn-secondary">Kembali</a>
    </div>

    <h3>Board yang Dihapus (Trash)</h3>

    <table class="table table-bordered">
        <thead class="text-center">
            <tr>
                <th>#</th>
                <th>Nama Board</th>
                <th>Jumlah Task</th>
                <th>Pemilik</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($boardsTrash as $board)
                <tr>
                    <td class="text-center">{{ $loop->iteration }}</td>

                    {{-- Nama Board --}}
                    <td>{{ $board->name }}</td>

                    {{-- Jumlah Task --}}
                    <td class="text-center">
                        {{ $board->tasks->count() }}
                    </td>

                    {{-- Pemilik Board --}}
                    <td>{{ $board->owner->name ?? 'Tidak diketahui' }}</td>

                    <td class="text-center d-flex gap-2 justify-content-center">

                        {{-- Restore --}}
                        <form action="{{ route('boards.restore', $board->id) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button class="btn btn-success btn-sm">Kembalikan</button>
                        </form>

                        {{-- Hapus Permanen --}}
                        <form action="{{ route('boards.delete_permanent', $board->id) }}" method="POST">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-danger btn-sm"
                                onclick="return confirm('Yakin ingin menghapus board ini secara permanen?')">
                                Hapus Permanen
                            </button>
                        </form>

                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="5" class="text-center text-muted">Tidak ada board di Trash.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
