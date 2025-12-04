<?php

namespace App\Http\Controllers;

use App\Models\Board;
use App\Models\User;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
use App\Mail\BoardInvite;
use Yajra\DataTables\Facades\DataTables;
use App\Exports\BoardExport;
use Maatwebsite\Excel\Facades\Excel;
use Barryvdh\DomPDF\Facade\Pdf;

class BoardController extends Controller
{
    public function index()
    {
        $boards = Board::with('tasks')->latest()->get();
        return view('boards.index', compact('boards'));
    }

    public function show(Board $board)
    {
        $tasks = $board->tasks()->latest()->get();
        $members = $board->members ?? collect();

        return view('boards.show', compact('board', 'tasks', 'members'));
    }

    public function chartData()
{

    $tasks = Task::where('status','done')->count(); 
    $labels = ['Done Tasks'];

    $data = [$tasks];

    return response()->json([
        'labels' => $labels,
        'data'   => $data
    ]);
}

    public function quickCreate()
    {
        $board = Board::create([
            'title' => 'Board Baru',
            'owner_id' => Auth::check() ? Auth::id() : null,
        ]);

        if (Auth::check()) {
            $board->members()->attach(Auth::id());
        }

        return redirect()->route('boards.show', $board->id)
            ->with('success', 'Board baru berhasil dibuat!');
    }

    public function destroy(Board $board)
    {
        $board->delete();
        return redirect()->route('boards.index')->with('success', 'Board berhasil dihapus!');
    }

    public function invite(Request $request, Board $board)
    {
        if (!Auth::check()) {
            return back()->with('error', 'Kamu harus login untuk mengundang teman.');
        }

        $request->validate(['email' => 'required|email']);
        $email = $request->email;

        $user = User::where('email', $email)->first();

        if ($user && $board->members()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'User sudah menjadi anggota board ini.');
        }

        if (!$user) {
            $randomPassword = Str::random(10);
            $user = User::create([
                'name' => 'Penerima',
                'email' => $email,
                'password' => bcrypt($randomPassword)
            ]);
        }

        $board->members()->attach($user->id);

        try {
            Mail::to($email)->send(new BoardInvite($board, Auth::user()));
            $mailMessage = 'Undangan telah dikirim ke ' . $email . '.';
        } catch (\Exception $e) {
            \Log::error("Gagal mengirim email: " . $e->getMessage());
            $mailMessage = 'Anggota ditambahkan, tapi email gagal dikirim.';
        }

        return back()->with('success', $mailMessage);
    }

    public function datatables(Request $request)
    {
        $boards = Board::with('owner', 'tasks')->select('boards.*');

        return DataTables::of($boards)
            ->addIndexColumn()
            ->addColumn('title_link', function ($board) {
                return '<a href="' . route('boards.show', $board->id) . '">' . e($board->title) . '</a>';
            })
            ->addColumn('owner_name', fn($board) => $board->owner?->name ?? '-')
            ->addColumn('tasks_count', fn($board) => $board->tasks->count())
            ->addColumn('created_at_formatted', fn($board) => $board->created_at->format('d M Y'))
            ->addColumn('action', function ($board) {

                $btnShow = '<a href="' . route('boards.show', $board->id) . '" class="btn btn-primary me-1 btn-sm">Lihat</a>';

                $btnDelete = '
                <form action="' . route('boards.destroy', $board->id) . '" method="POST" style="display:inline-block">
                    ' . csrf_field() . method_field('DELETE') . '
                    <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm(\'Yakin ingin menghapus board ini?\')">Hapus</button>
                </form>';

                $btnExportCsv = '<a href="' . route('boards.export', $board->id) . '" class="btn btn-secondary btn-sm me-1">CSV</a>';


                $btnExportPdf = '<a href="' . route('boards.exportPdf', $board->id) . '" class="btn btn-danger btn-sm me-1">PDF</a>';

                return '<div class="d-flex flex-wrap">'
                    . $btnExportCsv
                    . $btnExportPdf
                    . $btnShow
                    . $btnDelete
                    . '</div>';
            })
            ->filter(function ($query) use ($request) {
                if ($search = $request->input('search.value')) {
                    $query->where('title', 'like', "%{$search}%")
                        ->orWhereHas('owner', fn($q) => $q->where('name', 'like', "%{$search}%"));
                }
            })
            ->rawColumns(['title_link', 'action'])
            ->make(true);
    }


    public function updateTitle(Request $request, Board $board)
    {
        $request->validate(['title' => 'required|string|max:255']);

        $board->update(['title' => $request->title]);

        return redirect()->route('boards.show', $board->id)
            ->with('success', 'Judul board berhasil diperbarui!');
    }

    public function export(Board $board)
    {
        return Excel::download(new BoardExport($board), 'board-' . $board->id . '.csv');
    }

    /**
     * 🔹 EXPORT PDF (ditambahkan)
     */
    public function exportPdf(Board $board)
    {
        $html = "<h2>Board: {$board->title}</h2>";

        $html .= "<table border='1' width='100%' cellspacing='0' cellpadding='5'>
                <tr>
                    <th>#</th>
                    <th>Task</th>
                    <th>Status</th>
                </tr>";

        foreach ($board->tasks as $i => $task) {
            $html .= "
            <tr>
                <td>" . ($i + 1) . "</td>
                <td>{$task->title}</td>
                <td>{$task->status}</td>
            </tr>";
        }

        $html .= "</table>";

        // ↓↓↓ gunakan facade "Pdf" bukan \PDF
        $pdf = Pdf::loadHTML($html);

        return $pdf->download('board-' . $board->id . '.pdf');
    }


    public function trash()
    {
        $boardsTrash = Board::onlyTrashed()->with('tasks', 'owner')->get();
        return view('boards.trash', compact('boardsTrash'));
    }

    public function restore($id)
    {
        $board = Board::onlyTrashed()->findOrFail($id);
        $board->restore();

        return redirect()->route('boards.index')
            ->with('success', 'Board berhasil dikembalikan!');
    }

    public function deletePermanent($id)
    {
        $board = Board::onlyTrashed()->findOrFail($id);
        $board->forceDelete();

        return redirect()->route('boards.index')
            ->with('success', 'Board berhasil dihapus permanen!');
    }

}
