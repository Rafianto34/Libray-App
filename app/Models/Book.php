<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Book extends Model
{
    use HasFactory;
    protected $fillable = ['title', 'genre', 'author_id', 'publisher_id', 'published_year', 'photo'];

    public function author() {
    return $this->belongsTo(Author::class);
}

public function publisher() {
    return $this->belongsTo(Publisher::class);
}
}
