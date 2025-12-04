@extends('templates.app')

@section('content')
<style>
/* === STYLING === */
body { background: linear-gradient(135deg, #fceabb 0%, #f8b195 50%, #cfd9df 100%); min-height: 100vh; font-family: 'Poppins', sans-serif; }
.container { padding: 50px; }
.header-actions { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; position: relative; }
.header-actions h2 { font-weight: 700; color: #333; text-shadow: 0 1px 3px rgba(0,0,0,0.15); position: absolute; left: 50%; transform: translateX(-50%); }
.header-actions .btn { background: #ffffff; color: #333; font-weight: 600; border-radius: 30px; padding: 10px 18px; border: none; box-shadow: 0 3px 6px rgba(0,0,0,0.15); transition: all 0.3s ease; }
.header-actions .btn:hover { transform: scale(1.05); background: #fff3cd; }
.back-btn { background: transparent; border: none; color: #333; font-weight: 600; display: flex; align-items: center; text-decoration: none; transition: all 0.2s ease; }
.back-btn:hover { color: #6c63ff; transform: translateX(-3px); }
.board-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(270px, 1fr)); gap: 25px; }
.board-card { background: #fff; border-radius: 18px; box-shadow: 0 6px 14px rgba(0,0,0,0.15); padding: 25px; display: flex; flex-direction: column; justify-content: space-between; }
.board-card:hover { transform: translateY(-5px); box-shadow: 0 10px 25px rgba(0,0,0,0.2); }
.board-title { font-size: 1.3rem; font-weight: 700; color: #333; }
.task-item { background: linear-gradient(90deg, #a8edea 0%, #fed6e3 100%); border-radius: 8px; padding: 6px 10px; margin-top: 6px; font-size: 0.95rem; font-weight: 500; }
.text-muted { font-size: 0.9rem; color: #888; }
.card-actions { display: flex; justify-content: flex-start; gap: 5px; margin-top: 15px; flex-wrap: wrap; }
.card-actions .btn { border-radius: 8px; padding: 6px 10px; font-size: 0.85rem; }
.btn-primary { background: #6c63ff; border: none; }
.btn-danger { background: #ff4e50; border: none; }
.btn-secondary { background: #6c757d; border: none; }
.btn-warning { background: #ffc107; border: none; color: #fff; }
.btn-primary:hover { background: #5a54e8; }
.btn-danger:hover { background: #ff3b3d; }
.btn-secondary:hover { background: #5a6268; }
.btn-warning:hover { background: #e0a800; }
#customSearch { max-width: 300px; margin-bottom: 15px; }
</style>

<div class="container">
    <div class="header-actions">
        <a href="{{ route('landing') }}" class="back-btn">← Kembali</a>
        <h2>📋 Daftar Board</h2>

        <div class="d-flex gap-2">
            <form action="{{ route('boards.quickCreate') }}" method="POST">
                @csrf
                <button type="submit" class="btn">+ Buat Board</button>
            </form>
            <a href="{{ route('boards.trash') }}" class="btn btn-secondary">Trash Board</a>
        </div>
    </div>

    {{-- Alert --}}
    @if(session('success'))
        <div class="alert alert-success shadow-sm rounded">{{ session('success') }}</div>
    @endif
    @if(session('error'))
        <div class="alert alert-danger shadow-sm rounded">{{ session('error') }}</div>
    @endif

    {{-- Kotak search --}}
    <input type="text" id="customSearch" class="form-control" placeholder="Cari judul board atau owner...">

    {{-- DataTables --}}
    <div class="card shadow-sm p-4 bg-white rounded mb-5">
        <div class="table-responsive">
            <table id="boardsTable" class="table table-striped align-middle">
                <thead>
                <tr>
                    <th>#</th>
                    <th>Judul</th>
                    <th>Pemilik</th>
                    <th>Jumlah Task</th>
                    <th>Tanggal Dibuat</th>
                    <th>Aksi</th>
                </tr>
                </thead>
            </table>
        </div>
    </div>

    {{-- Board Cards --}}
    <div class="board-grid">
        @forelse($boards as $board)
            <div class="board-card">
                <div>
                    <div class="board-title">{{ $board->title }}</div>
                    @php $doneTasks = $board->tasks ?? collect(); @endphp
                    @if($doneTasks->where('status','done')->isEmpty())
                        <div class="text-muted mt-2">Belum ada tugas.</div>
                    @else
                        @foreach($doneTasks->where('status','done') as $task)
                            <div class="task-item">✅ {{ $task->title }}</div>
                        @endforeach
                    @endif
                </div>
                <div class="card-actions">
                    <a href="{{ route('boards.export', $board->id) }}" class="btn btn-secondary btn-sm">Export (.xlsx)</a>
                    <a href="{{ route('boards.show', $board->id) }}" class="btn btn-primary btn-sm">Lihat Board</a>
                    <form action="{{ route('boards.destroy', $board->id) }}" method="POST" onsubmit="return confirm('Yakin ingin menghapus board ini?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-sm">Hapus</button>
                    </form>
                </div>
            </div>
        @empty
            <div class="text-center text-dark fw-semibold mt-5">Belum ada board. Yuk buat yang pertama!</div>
        @endforelse
    </div>

    <div class="row mt-5">
        <div class="col-6">
            <h5>Progres</h5>
            <canvas id="chartbar"></canvas>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
/* === DATATABLES === */
$(function() {
    let table = $('#boardsTable').DataTable({
        processing: true,
        serverSide: true,
        ajax: "{{ route('boards.datatables') }}",
        columns: [
            { data: 'DT_RowIndex', orderable: false, searchable: false },
            { data: 'title_link' },
            { data: 'owner_name' },
            { data: 'tasks_count' },
            { data: 'created_at_formatted' },
            { data: 'action', orderable: false, searchable: false },
        ],
        order: [[1, 'asc']],
        lengthMenu: [5,10,25,50],
        language: {
            sLengthMenu: "Tampilkan _MENU_ data",
            sInfo: "Menampilkan _START_ - _END_ dari _TOTAL_ data",
            sZeroRecords: "Tidak ada board ditemukan",
        }
    });

    $('#customSearch').keyup(function() {
        table.search(this.value).draw();
    });
});


let labelChartBar = null;
let dataChartBar = null;

$(function () {
    $.ajax({
        url: "{{ route('boards.chartData') }}",
        method: 'GET',
        success: function(response) {
            labelChartBar = response.labels;
            dataChartBar = response.data;
            showChartBar();
        },
        error: function(err) {
            console.error("Gagal mengambil chart data", err);
        }
    });
});


function showChartBar() {
    const ctxBar = document.getElementById('chartbar');

    new Chart(ctxBar, {
        type: 'bar',
        data: {
            labels: labelChartBar,
            datasets: [{
                label: 'Jumlah Task Selesai',
                data: dataChartBar,
                backgroundColor: 'rgba(108, 99, 255, 0.7)',
                borderColor: 'rgba(108, 99, 255, 1)',
                borderWidth: 1
            }]
        },
        options: {
            scales: {
                y: { beginAtZero: true }
            }
        }
    });
}
</script>
@endpush
