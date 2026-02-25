<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ISO45001Seeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $standardId = DB::table('standards')->insertGetId([
            'code' => 'ISO 45001:2018',
            'name' => 'Occupational Health and Safety Management System',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $clauses = [

            ['1','Ruang Lingkup',null],
            ['2','Acuan Normatif',null],
            ['3','Istilah dan Definisi',null],

            // 4 Konteks
            ['4','Konteks Organisasi',null],
            ['4.1','Memahami Organisasi dan Konteksnya','4'],
            ['4.2','Memahami Kebutuhan dan Harapan Pekerja dan Pihak yang Berkepentingan Lainnya','4'],
            ['4.3','Menentukan Ruang Lingkup Sistem Manajemen K3','4'],
            ['4.4','Sistem Manajemen K3','4'],

            // 5 Kepemimpinan dan Partisipasi
            ['5','Kepemimpinan dan Partisipasi Pekerja',null],
            ['5.1','Kepemimpinan dan Komitmen','5'],
            ['5.2','Kebijakan OH&S (K3)','5'],
            ['5.3','Peran, Tanggung Jawab, dan Wewenang Organisasi','5'],
            ['5.4','Konsultasi dan Partisipasi Pekerja','5'],

            // 6 Perencanaan
            ['6','Perencanaan',null],
            ['6.1','Tindakan untuk Mengatasi Risiko dan Peluang','6'],
            ['6.1.1','Umum','6.1'],
            ['6.1.2','Identifikasi Bahaya dan Penilaian Risiko & Peluang','6.1'],
            ['6.1.2.1','Identifikasi Bahaya','6.1.2'],
            ['6.1.2.2','Penilaian Risiko OH&S dan Risiko Lainnya Terhadap Sistem Manajemen OH&S','6.1.2'],
            ['6.1.2.3','Penilaian Peluang OH&S dan Peluang Lainnya Terhadap Sistem Manajemen OH&S','6.1.2'],
            ['6.1.3','Penentuan Persyaratan Hukum dan Persyaratan Lainnya','6.1'],
            ['6.1.4','Merencanakan Tindakan','6.1'],

            ['6.2','Sasaran OH&S dan Perencanaan untuk Mencapainya','6'],
            ['6.2.1','Sasaran K3','6.2'],
            ['6.2.2','Perencanaan Untuk Mencapai Tujuan OH&S','6.2'],

            // 7 Dukungan
            ['7','Dukungan',null],
            ['7.1','Sumber Daya','7'],
            ['7.2','Kompetensi','7'],
            ['7.3','Kesadaran','7'],
            ['7.4','Komunikasi','7'],
            ['7.4.1','Umum','7.4'],
            ['7.4.2','Komunikasi Internal','7.4'],
            ['7.4.3','Komunikasi Eksternal','7.4'],
            ['7.5','Informasi Terdokumentasi','7'],
            ['7.5.1','Umum','7.5'],
            ['7.5.2','Pembuatan dan Pembaruan','7.5'],
            ['7.5.3','Pengendalian Informasi Terdokumentasi','7.5'],

            // 8 Operasi
            ['8','Operasi',null],
            ['8.1','Perencanaan dan Pengendalian Operasional','8'],
            ['8.1.1','Umum','8.1'],
            ['8.1.2','Menghilangkan Bahaya dan Pengurangan Risiko OH&S','8.1'],
            ['8.1.3','Manajemen Perubahan','8.1'],
            ['8.1.4','Pengadaan','8.1'],
            ['8.1.4.1','Umum','8.1.4'],
            ['8.1.4.2','Kontraktor','8.1.4'],
            ['8.1.4.3','Outsourcing','8.1.4'],
            ['8.2','Kesiapan dan Tanggap Darurat','8'],

            // 9 Evaluasi
            ['9','Evaluasi Kinerja',null],
            ['9.1','Pemantauan, Pengukuran, Analisis dan Evaluasi Kinerja','9'],
            ['9.1.1','Umum','9.1'],
            ['9.1.2','Evaluasi Kepatuhan','9.1'],
            ['9.2','Audit Internal','9'],
            ['9.2.1','Umum','9.2'],
            ['9.2.2','Program Audit Internal','9.2'],
            ['9.3','Tinjauan Manajemen','9'],

            // 10 Peningkatan
            ['10','Peningkatan',null],
            ['10.1','Umum','10'],
            ['10.2','Insiden, Ketidaksesuaian dan Tindakan Koreksi','10'],
            ['10.3','Perbaikan Berkesinambungan','10'],
        ];

        foreach ($clauses as $clause) {

            $parentId = null;

            if ($clause[2]) {
                $parent = DB::table('clauses')
                    ->where('standard_id', $standardId)
                    ->where('clause_number', $clause[2])
                    ->first();

                if ($parent) {
                    $parentId = $parent->id;
                }
            }

            DB::table('clauses')->insert([
                'standard_id' => $standardId,
                'clause_number' => $clause[0],
                'title' => $clause[1],
                'parent_id' => $parentId,
                'created_at' => $now,
                'updated_at' => $now,
            ]);
        }
    }
}