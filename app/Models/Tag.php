<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Factories\HasFactory;



#[Fillable(['name'])]
class Tag extends Model
{
    use HasFactory;
    public function notes(): BelongsToMany
    {
        return $this->belongsToMany(
            Note::class,
            'notes_tags',
            'tag_id',
            'note_id'
        );
    }
}
