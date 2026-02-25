<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ISO50001Seeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $standardId = DB::table('standards')->insertGetId([
            'code' => 'ISO 50001:2018',
            'name' => 'Energy Management System',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $clauses = [

            ['1','Ruang Lingkup',null],
            ['2','Acuan Normatif',null],
            ['3','Istilah dan Definisi',null],

            // 3.5 Istilah Energi
            ['3.5','Istilah Terkait Energi','3'],
            ['3.5.1','Energi','3.5'],
            ['3.5.2','Konsumsi Energi','3.5'],
            ['3.5.3','Efisiensi Energi','3.5'],
            ['3.5.4','Pemanfaatan Energi','3.5'],
            ['3.5.5','Tinjauan Energi','3.5'],
            ['3.5.6','Pemanfaatan Energi Signifikan','3.5'],

            // 4 Konteks
            ['4','Konteks Organisasi',null],
            ['4.1','Memahami Organisasi dan Konteksnya','4'],
            ['4.2','Memahami Kebutuhan dan Ekspektasi Pihak Berkepentingan','4'],
            ['4.3','Menentukan Ruang Lingkup Sistem Manajemen Energi','4'],
            ['4.4','Sistem Manajemen Energi','4'],

            // 5 Kepemimpinan
            ['5','Kepemimpinan',null],
            ['5.1','Kepemimpinan dan Komitmen','5'],
            ['5.2','Kebijakan Energi','5'],
            ['5.3','Peran, Tanggung Jawab dan Wewenang Organisasi','5'],

            // 6 Perencanaan
            ['6','Perencanaan',null],
            ['6.1','Tindakan untuk Mengatasi Risiko dan Peluang','6'],
            ['6.2','Tujuan, Target Energi, dan Perencanaan untuk Mencapainya','6'],
            ['6.3','Tinjauan Energi','6'],
            ['6.4','Indikator Kinerja Energi','6'],
            ['6.5','Baseline Energi','6'],
            ['6.6','Perencanaan Pengumpulan Data Energi','6'],

            // 7 Dukungan
            ['7','Dukungan',null],
            ['7.1','Sumber Daya','7'],
            ['7.2','Kompetensi','7'],
            ['7.3','Kepedulian','7'],
            ['7.4','Komunikasi','7'],
            ['7.5','Informasi Terdokumentasi','7'],
            ['7.5.1','Umum','7.5'],
            ['7.5.2','Membuat dan Memperbaharui','7.5'],
            ['7.5.3','Pengendalian Informasi Terdokumentasi','7.5'],

            // 8 Operasi
            ['8','Operasi',null],
            ['8.1','Perencanaan dan Pengendalian Operasi','8'],
            ['8.2','Desain','8'],
            ['8.3','Pengadaan','8'],

            // 9 Evaluasi
            ['9','Evaluasi Kinerja',null],
            ['9.1','Pemantauan, Pengukuran, Analisis dan Evaluasi Energi dan EnMS','9'],
            ['9.1.1','Umum','9.1'],
            ['9.1.2','Evaluasi Kesesuaian dengan Persyaratan Legal dan Persyaratan Lain','9.1'],
            ['9.2','Audit Internal','9'],
            ['9.3','Tinjauan Manajemen','9'],

            // 10 Peningkatan
            ['10','Peningkatan',null],
            ['10.1','Ketidaksesuaian dan Tindakan Korektif','10'],
            ['10.2','Peningkatan Berkelanjutan','10'],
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