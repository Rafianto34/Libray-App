<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class LibrarySeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
   public function run()
{
    // Create Admin User
    \App\Models\User::create([
        'name' => 'Admin Library',
        'email' => 'admin@example.com',
        'password' => \Illuminate\Support\Facades\Hash::make('password'),
    ]);

    $author = \App\Models\Author::create(['name' => 'Fiersa Besari', 'bio' => 'Penulis dan Musisi']);
    $publisher = \App\Models\Publisher::create(['name' => 'Media Kita', 'address' => 'Jakarta']);
    
    \App\Models\Book::create([
        'title' => 'Garis Waktu',
        'genre' => 'Novel',
        'author_id' => $author->id,
        'publisher_id' => $publisher->id,
        'published_year' => 2016
    ]);
}
}
