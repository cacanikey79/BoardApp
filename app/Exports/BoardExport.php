<?php

namespace App\Exports;

use App\Models\Board;
use Maatwebsite\Excel\Concerns\FromCollection;
use Maatwebsite\Excel\Concerns\WithHeadings;

class BoardExport implements FromCollection, WithHeadings
{
    protected $board;

    public function __construct(Board $board)
    {
        $this->board = $board;
    }

    // Ambil data tasks dari board tertentu
    public function collection()
    {
        return $this->board->tasks->map(function ($task) {
            return [
                'Judul Task' => $task->title,
                'Status' => $task->status,
                'Dibuat pada' => $task->created_at->format('d-m-Y H:i'),
            ];
        });
    }

    // Heading kolom Excel
    public function headings(): array
    {
        return ['Judul Task', 'Status', 'Dibuat pada'];
    }
}
