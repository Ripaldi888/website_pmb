<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class AnswerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $array = [
            [
                "id_question" => 1,
                "choices" => "A. <h1>",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 1,
                "choices" => "B. <h6>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 1,
                "choices" => "C. <header>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 1,
                "choices" => "D. <head>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 2,
                "choices" => "A. Menampilkan gambar",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 2,
                "choices" => "B. Membuat hyperlink",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 2,
                "choices" => "C. Membuat tabel",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 2,
                "choices" => "D. Membuat daftar",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 3,
                "choices" => "A. <picture>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 3,
                "choices" => "B. <src>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 3,
                "choices" => "C. <image>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 3,
                "choices" => "D. <img>",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 4,
                "choices" => "A. <ul>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 4,
                "choices" => "B. <li>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 4,
                "choices" => "C. <ol>",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 4,
                "choices" => "D. <dl>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 5,
                "choices" => "A. <br>",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 5,
                "choices" => "B. <hr>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 5,
                "choices" => "C. <p>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 5,
                "choices" => "D. <span>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 6,
                "choices" => "A. <table>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 6,
                "choices" => "B. <div> ",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 6,
                "choices" => "C. <form>",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 6,
                "choices" => "D. <fieldset>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 7,
                "choices" => "A. <strong> digunakan untuk menekankan teks, sedangkan <b> hanya membuat teks menjadi tebal",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 7,
                "choices" => "B. <b> digunakan untuk teks penting, sedangkan <strong> hanya gaya visual",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 7,
                "choices" => "C. Tidak ada perbedaan",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 7,
                "choices" => "D. <b> hanya berfungsi di browser lama",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 8,
                "choices" => "A. action",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 8,
                "choices" => "B. method",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 8,
                "choices" => "C. enctype",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 8,
                "choices" => "D. Semua benar",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 9,
                "choices" => "A. Menambahkan teks bawaan di dalam input sebelum pengguna mengetik",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 9,
                "choices" => "B. Mengubah warna teks input",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 9,
                "choices" => "C. Menentukan ukuran input",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 9,
                "choices" => "D. Menentukan apakah input wajib diisi atau tidak",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 10,
                "choices" => "A. <tr>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 10,
                "choices" => "B. <table>",
                "correctAnswer" => 1,
            ],
            [
                "id_question" => 10,
                "choices" => "C. <td>",
                "correctAnswer" => 0,
            ],
            [
                "id_question" => 10,
                "choices" => "D. <tab>",
                "correctAnswer" => 0,
            ],

    ];
    DB::table('answers')->insert($array);

    }
}
