<?php

namespace App\Http\Controllers;

use App\Models\Task;
use Illuminate\Http\Request;

class TaskController extends Controller
{
    /**
     * Simpan tugas baru ke dalam board
     */
    public function store(Request $request)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'status'      => 'nullable|string|in:todo,inprogress,done',
            'board_id'    => 'required|exists:boards,id',
        ]);

        Task::create([
            'title'       => $request->title,
            'description' => $request->description,
            'status'      => $request->status ?? 'todo',
            'board_id'    => $request->board_id,
            'completed'   => false,
        ]);

        return redirect()
            ->route('boards.show', $request->board_id)
            ->with('success', '✅ Tugas berhasil ditambahkan!');
    }

    /**
     * Toggle status selesai / belum
     */
    public function toggle(Task $task)
    {
        $task->update(['completed' => !$task->completed]);

        return redirect()
            ->route('boards.show', $task->board_id)
            ->with('success', '✅ Status tugas diperbarui!');
    }

    /**
     * Tampilkan halaman edit tugas
     */
    public function edit(Task $task)
    {
        // Kirim task ke view edit (view sudah kamu buat)
        return view('tasks.edit', compact('task'));
    }

    /**
     * Update data tugas
     */
    public function update(Request $request, Task $task)
    {
        $request->validate([
            'title'       => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
        ]);

        $task->update([
            'title'       => $request->title,
            'description' => $request->description,
        ]);

        return redirect()
            ->route('boards.show', $task->board_id)
            ->with('success', '✏️ Tugas berhasil diperbarui!');
    }

    /**
     * Hapus tugas
     */
    public function destroy(Task $task)
    {
        $boardId = $task->board_id;
        $task->delete();

        return redirect()
            ->route('boards.show', $boardId)
            ->with('success', '🗑️ Tugas berhasil dihapus!');
    }
}
