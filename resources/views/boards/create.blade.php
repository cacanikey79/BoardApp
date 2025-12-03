@extends('templates.app')

@section('content')
<div class="container mt-5">
    <div class="row justify-content-center">
        <div class="col-md-6">

            <div class="card shadow-sm">
                <div class="card-header bg-primary text-white">
                    <h4 class="mb-0">+ Buat Board Baru</h4>
                </div>

                <div class="card-body">
                    {{-- Tampilkan error validasi --}}
                    @if ($errors->any())
                        <div class="alert alert-danger">
                            <ul class="mb-0">
                                @foreach ($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    <form action="{{ route('boards.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Nama Board</label>
                            <input type="text" class="form-control" id="name" name="name" placeholder="Masukkan nama board" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi (opsional)</label>
                            <textarea class="form-control" id="description" name="description" rows="3" placeholder="Deskripsi singkat board"></textarea>
                        </div>

                        <button type="submit" class="btn btn-success w-100">Buat Board</button>
                        <a href="{{ route('boards.index') }}" class="btn btn-secondary w-100 mt-2">Kembali</a>
                    </form>

                </div>
            </div>

        </div>
    </div>
</div>
@endsection
