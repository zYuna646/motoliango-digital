<?php

namespace Database\Seeders;

use App\Models\InterpretasiHasil;
use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use App\Models\PilihanJawaban;
use Illuminate\Database\Seeder;

class IIEFKuesionerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create IIEF Kuesioner
        $kuesioner = Kuesioner::create([
            'name' => 'IIEF',
            'description' => 'International Index of Erectile Function - Kuesioner untuk menilai fungsi ereksi'
        ]);

        // Pertanyaan 1
        $pertanyaan1 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Bagaimana tingkat keyakinan Anda bahwa Anda dapat ereksi dan mempertahankan ereksi untuk melakukan aktivitas seksual?',
            'urutan' => 1
        ]);

        // Pilihan jawaban pertanyaan 1
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Sangat rendah',
            'skor' => 1
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Rendah',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Cukup',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Tinggi',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Sangat Tinggi',
            'skor' => 5
        ]);

        // Pertanyaan 2
        $pertanyaan2 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Pada saat Anda ereksi setelah mengalami perangsangan seksual, seberapa sering penis Anda cukup keras untuk dapat masuk ke dalam vagina pasangan Anda?',
            'urutan' => 2
        ]);

        // Pilihan jawaban pertanyaan 2
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Tidak ada aktivitas seksual',
            'skor' => 0
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Tidak pernah atau hampir tidak pernah',
            'skor' => 1
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Sesekali (kurang dari 50%)',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Kadang-kadang (sekitar 50%)',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Sering (Lebih dari 50%)',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Selalu atau hampir selalu',
            'skor' => 5
        ]);

        // Pertanyaan 3
        $pertanyaan3 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Setelah penis masuk ke dalam vagina pasangan Anda, seberapa sering anda mampu mempertahankan penis tetap keras?',
            'urutan' => 3
        ]);

        // Pilihan jawaban pertanyaan 3
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Tidak ada aktivitas seksual',
            'skor' => 0
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Tidak pernah atau hampir tidak pernah',
            'skor' => 1
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Sesekali (kurang dari 50%)',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Kadang-kadang (sekitar 50%)',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Sering (Lebih dari 50%)',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Selalu atau hampir selalu',
            'skor' => 5
        ]);

        // Pertanyaan 4
        $pertanyaan4 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Ketika melakukan aktivitas seksual, seberapa sulit Anda mempertahankan ereksi sampai ejakulasi?',
            'urutan' => 4
        ]);

        // Pilihan jawaban pertanyaan 4
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Tidak ada aktivitas seksual',
            'skor' => 0
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Sangat sulit sekali',
            'skor' => 1
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Sangat sulit',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Sulit',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Sedikit sulit',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Tidak sulit',
            'skor' => 5
        ]);

        // Pertanyaan 5
        $pertanyaan5 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Dalam 4 minggu terakhir, seberapa sering Anda mengalami ketidaknyamanan atau nyeri selama penetrasi vagina (masuknya alat kelamin suami ke dalam vagina)?',
            'urutan' => 5
        ]);

        // Pilihan jawaban pertanyaan 5
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Tidak ada aktivitas seksual',
            'skor' => 0
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Tidak pernah atau hampir tidak pernah',
            'skor' => 5
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Sesekali (kurang dari 50%)',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Kadang-kadang (sekitar 50%)',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Sering (Lebih dari 50%)',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Selalu atau hampir selalu',
            'skor' => 1
        ]);

        // Interpretasi hasil
        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 22,
            'skor_max' => 25,
            'label' => 'Tidak ada disfungsi ereksi',
            'deskripsi' => 'Fungsi ereksi Anda normal.'
        ]);

        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 17,
            'skor_max' => 21,
            'label' => 'Disfungsi ereksi ringan',
            'deskripsi' => 'Anda mengalami disfungsi ereksi ringan. Konsultasikan dengan dokter untuk penanganan lebih lanjut.'
        ]);

        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 12,
            'skor_max' => 16,
            'label' => 'Disfungsi ereksi ringan-sedang',
            'deskripsi' => 'Anda mengalami disfungsi ereksi ringan-sedang. Disarankan untuk berkonsultasi dengan dokter spesialis.'
        ]);

        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 8,
            'skor_max' => 11,
            'label' => 'Disfungsi ereksi sedang',
            'deskripsi' => 'Anda mengalami disfungsi ereksi sedang. Segera konsultasikan dengan dokter spesialis untuk penanganan yang tepat.'
        ]);

        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 5,
            'skor_max' => 7,
            'label' => 'Disfungsi ereksi berat',
            'deskripsi' => 'Anda mengalami disfungsi ereksi berat. Sangat disarankan untuk segera berkonsultasi dengan dokter spesialis.'
        ]);
    }
}