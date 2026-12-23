<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;


#[Fillable(['user_id', 'title', 'content', 'is_archived'])]
class Note extends Model
{
    use HasFactory;
    protected function casts(): array
    {
        return [
            'user_id' => 'integer',
            'is_archived' => 'boolean'
        ];
    }
    public function tags(): BelongsToMany
    {
        return $this->belongsToMany(
            Tag::class,
            'notes_tags',
            'note_id',
            'tag_id'
        );
    }
}
