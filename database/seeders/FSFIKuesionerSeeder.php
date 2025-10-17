<?php

namespace Database\Seeders;

use App\Models\InterpretasiHasil;
use App\Models\Kuesioner;
use App\Models\Pertanyaan;
use App\Models\PilihanJawaban;
use Illuminate\Database\Seeder;

class FSFIKuesionerSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Create FSFI Kuesioner
        $kuesioner = Kuesioner::create([
            'name' => 'FSFI',
            'description' => 'Female Sexual Function Index - Kuesioner untuk menilai fungsi seksual wanita'
        ]);

        // Pertanyaan 1
        $pertanyaan1 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Bagaimana Anda mengukur tingkat hasrat (gairah) atau ketertarikan seksual Anda?',
            'urutan' => 1
        ]);

        // Pilihan jawaban pertanyaan 1
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Sangat tinggi',
            'skor' => 5
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Tinggi',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Cukup tinggi',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Rendah',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan1->id,
            'jawaban' => 'Sangat rendah atau tidak ada sama sekali',
            'skor' => 1
        ]);

        // Pertanyaan 2
        $pertanyaan2 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Bagaimana Anda mengukur tingkat rangsangan seksual (terangsang) selama aktivitas seksual atau hubungan seksual?',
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
            'jawaban' => 'Sangat tinggi',
            'skor' => 5
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Tinggi',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Cukup',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Rendah',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan2->id,
            'jawaban' => 'Sangat rendah atau tidak ada sama sekali',
            'skor' => 1
        ]);

        // Pertanyaan 3
        $pertanyaan3 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Seberapa sering Anda mengalami lubrikasi (basah) selama aktivitas seksual atau hubungan seksual?',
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
            'jawaban' => 'Hampir selalu atau selalu',
            'skor' => 5
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Sebagian besar waktu',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Kadang – kadang',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Hanya beberapa kali',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan3->id,
            'jawaban' => 'Hampir tidak pernah atau tidak pernah',
            'skor' => 1
        ]);

        // Pertanyaan 4
        $pertanyaan4 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Seberapa sering Anda mengalami orgasme (klimaks) selama aktivitas seksual?',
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
            'jawaban' => 'Hampir selalu atau selalu',
            'skor' => 5
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Sebagian besar waktu',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Kadang – kadang',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Hanya beberapa kali',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan4->id,
            'jawaban' => 'Hampir tidak pernah atau tidak pernah',
            'skor' => 1
        ]);

        // Pertanyaan 5
        $pertanyaan5 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Seberapa puas Anda dengan kehidupan seksual Anda secara keseluruhan?',
            'urutan' => 5
        ]);

        // Pilihan jawaban pertanyaan 5
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Sangat puas',
            'skor' => 5
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Puas',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Seimbang puas dan tidak puas',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Tidak puas',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan5->id,
            'jawaban' => 'Sangat tidak puas',
            'skor' => 1
        ]);

        // Pertanyaan 6
        $pertanyaan6 = Pertanyaan::create([
            'kuesioner_id' => $kuesioner->id,
            'pertanyaan' => 'Seberapa sering Anda mengalami ketidaknyamanan atau nyeri selama penetrasi vagina (masuknya alat kelamin suami ke dalam vagina)?',
            'urutan' => 6
        ]);

        // Pilihan jawaban pertanyaan 6
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan6->id,
            'jawaban' => 'Tidak ada aktivitas seksual',
            'skor' => 0
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan6->id,
            'jawaban' => 'Hampir selalu atau selalu',
            'skor' => 1
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan6->id,
            'jawaban' => 'Sebagian besar waktu',
            'skor' => 2
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan6->id,
            'jawaban' => 'Kadang – kadang',
            'skor' => 3
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan6->id,
            'jawaban' => 'Hanya beberapa kali',
            'skor' => 4
        ]);
        PilihanJawaban::create([
            'pertanyaan_id' => $pertanyaan6->id,
            'jawaban' => 'Hampir tidak pernah atau tidak pernah',
            'skor' => 5
        ]);

        // Interpretasi Hasil
        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 26.55,
            'skor_max' => 36,
            'label' => 'Fungsi seksual normal',
            'deskripsi' => 'Anda memiliki fungsi seksual yang normal.'
        ]);

        InterpretasiHasil::create([
            'kuesioner_id' => $kuesioner->id,
            'skor_min' => 0,
            'skor_max' => 26.54,
            'label' => 'Indikasi disfungsi seksual',
            'deskripsi' => 'Anda memiliki indikasi disfungsi seksual. Disarankan untuk berkonsultasi dengan dokter spesialis.'
        ]);
    }
}