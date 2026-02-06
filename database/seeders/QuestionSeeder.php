<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class QuestionSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $array = [
            [
                "question" => "Tag HTML yang digunakan untuk membuat heading terbesar adalah?",
            ],
            [
                "question" => "Apa fungsi dari tag <a> dalam HTML?",

            ],
            [
                "question" => "Manakah dari berikut ini yang digunakan untuk menampilkan gambar di HTML?",
            ],
            [
                "question" => "Bagaimana cara membuat daftar bernomor di HTML?",
            ],
            [
                "question" => "Tag HTML yang digunakan untuk membuat baris baru adalah?",

            ],
            [
                "question" => "Elemen HTML manakah yang digunakan untuk membuat formulir?",
            ],
            [
                "question" => "Apa perbedaan antara <strong> dan <b> dalam HTML?",
            ],
            [
                "question" => "Atribut mana yang digunakan dalam tag <form> untuk mengirim data formulir ke server?",
            ],
            [
                "question" => "Apa fungsi dari atribut placeholder dalam elemen <input>?",
            ],
            [
                "question" => "Tag HTML manakah yang digunakan untuk membuat tabel?",
            ],
            ];

            DB::table('questions')->insert($array);

    }
}
