<?php

namespace Database\Seeders;
use App\Models\Note;
use App\Models\User;
use App\Models\Tag;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class NoteSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $missing=max(0,20-Note::count());
        if($missing===0)
            return;
        $users=User::all();
        $tags=Tag::all();
        if($users->isEmpty() ||$tags->isEmpty()) {
throw new \RuntimeException('Users and Tags must exists before creating Notes');
        }
        for($i=0;$i<$missing;$i++) {
            $note=Note::factory()->create([
                'user_id'=>$users->random()->id,
            ]);
            $tagsIds=$tags->random(min(2,$tags->count()))->modelKeys();
            $note->tags()->sync($tagsIds);
        }
    }
}
