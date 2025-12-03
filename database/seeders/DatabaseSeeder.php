<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\User;
use App\Models\Board;
use App\Models\Task;

class DatabaseSeeder extends Seeder
{
    public function run()
    {
        $user1 = User::create([
            'name' => 'Dewa User',
            'email' => 'dewa@example.com',
            'password' => bcrypt('password')
        ]);

        $user2 = User::create([
            'name' => 'Guest User',
            'email' => 'guest@example.com',
            'password' => bcrypt('password')
        ]);

        $board1 = Board::create(['title'=>'Board Utama','owner_id'=>$user1->id]);
        $board2 = Board::create(['title'=>'Board Kedua','owner_id'=>$user2->id]);

        $board1->members()->attach([$user1->id, $user2->id]);
        $board2->members()->attach([$user2->id]);

        Task::create(['board_id'=>$board1->id,'title'=>'Task 1','description'=>'Deskripsi task 1','status'=>'todo']);
        Task::create(['board_id'=>$board1->id,'title'=>'Task 2','description'=>'Deskripsi task 2','status'=>'inprogress']);
        Task::create(['board_id'=>$board1->id,'title'=>'Task 3','description'=>'Deskripsi task 3','status'=>'done']);
        Task::create(['board_id'=>$board2->id,'title'=>'Task A','description'=>'Deskripsi task A','status'=>'todo']);
        Task::create(['board_id'=>$board2->id,'title'=>'Task B','description'=>'Deskripsi task B','status'=>'done']);
    }
}
