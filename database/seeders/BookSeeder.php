<?php

namespace Database\Seeders;

use App\Models\Book;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BookSeeder extends Seeder
{
    public function run(): void
    {
        Book::create([
            'title' => 'Laravel untuk Pemula',
            'author' => 'Taylor Otwell',
            'description' => 'Pelajari Laravel dari dasar. Buku ini menjelaskan konsep-konsep penting Laravel untuk pemula.',
            'published_year' => 2023,
            'isbn' => '978-1-234567-89-0',
            'quantity' => 10,
        ]);

        Book::create([
            'title' => 'PHP Modern dan Clean Code',
            'author' => 'Robert C. Martin',
            'description' => 'Teknik menulis kode PHP yang bersih, mudah dipahami, dan dapat dimelihara dengan baik.',
            'published_year' => 2022,
            'isbn' => '978-2-234567-89-0',
            'quantity' => 15,
        ]);

        Book::create([
            'title' => 'Desain Database SQL',
            'author' => 'C.J. Date',
            'description' => 'Panduan lengkap untuk merancang database yang efisien menggunakan SQL.',
            'published_year' => 2021,
            'isbn' => '978-3-234567-89-0',
            'quantity' => 8,
        ]);

        Book::create([
            'title' => 'Web Development Modern',
            'author' => 'Kyle Simpson',
            'description' => 'Kumpulan best practices untuk pengembangan web modern menggunakan teknologi terkini.',
            'published_year' => 2023,
            'isbn' => '978-4-234567-89-0',
            'quantity' => 12,
        ]);

        Book::factory(6)->create();
    }
}
