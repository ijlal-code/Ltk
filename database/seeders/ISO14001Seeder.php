<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ISO14001Seeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $standardId = DB::table('standards')->insertGetId([
            'code' => 'ISO 14001:2015',
            'name' => 'Environmental Management System',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $clauses = [

            ['1','Ruang Lingkup',null],
            ['2','Acuan Normatif',null],
            ['3','Istilah dan Definisi',null],

            // 3.1
            ['3.1','Istilah yang Menyangkut Organisasi dan Kepemimpinan','3'],
            ['3.1.1','Sistem Manajemen','3.1'],
            ['3.1.2','Sistem Manajemen Lingkungan','3.1'],
            ['3.1.3','Kebijakan Lingkungan','3.1'],
            ['3.1.4','Organisasi','3.1'],
            ['3.1.5','Manajemen Puncak','3.1'],
            ['3.1.6','Pihak Berkepentingan','3.1'],

            // 3.2
            ['3.2','Istilah yang Menyangkut Perencanaan','3'],
            ['3.2.1','Lingkungan','3.2'],
            ['3.2.2','Aspek Lingkungan','3.2'],
            ['3.2.3','Kondisi Lingkungan','3.2'],
            ['3.2.4','Dampak Lingkungan','3.2'],
            ['3.2.5','Sasaran','3.2'],
            ['3.2.6','Sasaran Lingkungan','3.2'],
            ['3.2.7','Pencegahan Polusi','3.2'],
            ['3.2.8','Persyaratan','3.2'],
            ['3.2.9','Kewajiban Penaatan','3.2'],
            ['3.2.10','Risiko','3.2'],
            ['3.2.11','Risiko dan Peluang','3.2'],

            // 3.3
            ['3.3','Istilah yang Menyangkut Dukungan dan Operasi','3'],
            ['3.3.1','Kompetensi','3.3'],
            ['3.3.2','Informasi Terdokumentasi','3.3'],
            ['3.3.3','Daur Hidup','3.3'],
            ['3.3.4','Alih Daya','3.3'],
            ['3.3.5','Proses','3.3'],

            // 3.4
            ['3.4','Istilah yang Menyangkut Evaluasi dan Perbaikan Kinerja','3'],
            ['3.4.1','Audit','3.4'],
            ['3.4.2','Kesesuaian','3.4'],
            ['3.4.3','Ketidaksesuaian','3.4'],
            ['3.4.4','Tindakan Koreksi','3.4'],
            ['3.4.5','Perbaikan yang Terus-Menerus','3.4'],
            ['3.4.6','Efektivitas','3.4'],
            ['3.4.7','Indikator','3.4'],
            ['3.4.8','Pemantauan','3.4'],
            ['3.4.9','Pengukuran','3.4'],
            ['3.4.10','Kinerja','3.4'],
            ['3.4.11','Kinerja Lingkungan','3.4'],

            // 4
            ['4','Konteks Organisasi',null],
            ['4.1','Memahami Organisasi dan Konteksnya','4'],
            ['4.2','Memahami Kebutuhan dan Harapan Pihak yang Berkepentingan','4'],
            ['4.3','Menentukan Lingkup Sistem Manajemen Lingkungan','4'],
            ['4.4','Sistem Manajemen Lingkungan','4'],

            // 5
            ['5','Kepemimpinan',null],
            ['5.1','Kepemimpinan dan Komitmen','5'],
            ['5.2','Kebijakan Lingkungan','5'],
            ['5.3','Peran, Tanggung Jawab dan Wewenang Organisasi','5'],

            // 6
            ['6','Perencanaan',null],
            ['6.1','Tindakan untuk Menangani Risiko dan Peluang','6'],
            ['6.1.1','Umum','6.1'],
            ['6.1.2','Aspek Lingkungan','6.1'],
            ['6.1.3','Kewajiban Penaatan','6.1'],
            ['6.1.4','Perencanaan Tindakan','6.1'],
            ['6.2','Sasaran Lingkungan dan Perencanaan untuk Mencapainya','6'],
            ['6.2.1','Sasaran Lingkungan','6.2'],
            ['6.2.2','Perencanaan Tindakan Untuk Mencapai Sasaran Lingkungan','6.2'],

            // 7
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
            ['7.5.2','Membuat dan Memperbarui','7.5'],
            ['7.5.3','Pengendalian Informasi Terdokumentasi','7.5'],

            // 8
            ['8','Operasi',null],
            ['8.1','Perencanaan dan Pengendalian Operasional','8'],
            ['8.2','Kesiagaan dan Tanggap Darurat','8'],

            // 9
            ['9','Evaluasi Kinerja',null],
            ['9.1','Pemantauan, Pengukuran, Analisis dan Evaluasi','9'],
            ['9.1.1','Umum','9.1'],
            ['9.1.2','Evaluasi Penaatan','9.1'],
            ['9.2','Audit Internal','9'],
            ['9.2.1','Umum','9.2'],
            ['9.2.2','Program Audit Internal','9.2'],
            ['9.3','Tinjauan Manajemen','9'],

            // 10
            ['10','Perbaikan',null],
            ['10.1','Umum','10'],
            ['10.2','Ketidaksesuaian dan Tindakan Koreksi','10'],
            ['10.3','Perbaikan Terus-Menerus','10'],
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