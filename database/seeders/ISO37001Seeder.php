<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ISO37001Seeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $standardId = DB::table('standards')->insertGetId([
            'code' => 'ISO 37001:2016',
            'name' => 'Anti Bribery Management System',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $clauses = [

            ['1','Ruang Lingkup',null],
            ['2','Acuan Normatif',null],
            ['3','Istilah dan Definisi',null],

            // 3 Istilah
            ['3.1','Penyuapan','3'],
            ['3.2','Organisasi','3'],
            ['3.3','Pihak Berkepentingan / Pemangku Kepentingan','3'],
            ['3.4','Persyaratan','3'],
            ['3.5','Sistem Manajemen','3'],
            ['3.6','Manajemen Puncak','3'],
            ['3.7','Dewan Pengarah','3'],
            ['3.8','Fungsi Kepatuhan Anti Penyuapan','3'],
            ['3.9','Keefektifan','3'],
            ['3.10','Kebijakan','3'],
            ['3.11','Sasaran','3'],
            ['3.12','Risiko','3'],
            ['3.13','Kompetensi','3'],
            ['3.14','Informasi Terdokumentasi','3'],
            ['3.15','Proses','3'],
            ['3.16','Kinerja','3'],
            ['3.17','Alih Daya','3'],
            ['3.18','Pemantauan','3'],
            ['3.19','Pengukuran','3'],
            ['3.20','Audit','3'],
            ['3.21','Kesesuaian','3'],
            ['3.22','Ketidaksesuaian','3'],
            ['3.23','Tindakan Korektif','3'],
            ['3.24','Peningkatan Berkelanjutan','3'],
            ['3.25','Personel','3'],
            ['3.26','Rekan Bisnis','3'],
            ['3.27','Pejabat Publik','3'],
            ['3.28','Pihak Ketiga','3'],
            ['3.29','Konflik Kepentingan','3'],
            ['3.30','Uji Kelayakan','3'],

            // 4 Konteks
            ['4','Konteks Organisasi',null],
            ['4.1','Memahami Organisasi dan Konteksnya','4'],
            ['4.2','Memahami Kebutuhan dan Harapan Pemangku Kepentingan','4'],
            ['4.3','Menentukan Lingkup Sistem Manajemen Anti Penyuapan','4'],
            ['4.4','Sistem Manajemen Anti Penyuapan','4'],
            ['4.5','Penilaian Risiko Penyuapan','4'],

            // 5 Kepemimpinan
            ['5','Kepemimpinan',null],
            ['5.1','Kepemimpinan dan Komitmen','5'],
            ['5.1.1','Dewan Pengarah','5.1'],
            ['5.1.2','Manajemen Puncak','5.1'],
            ['5.2','Kebijakan Anti Penyuapan','5'],
            ['5.3','Peran, Tanggung Jawab dan Wewenang Organisasi','5'],
            ['5.3.1','Peran dan Tanggung Jawab','5.3'],
            ['5.3.2','Fungsi Kepatuhan Anti Penyuapan','5.3'],
            ['5.3.3','Pengambilan Keputusan yang Didelegasikan','5.3'],

            // 6 Perencanaan
            ['6','Perencanaan',null],
            ['6.1','Tindakan yang Ditujukan pada Risiko dan Peluang','6'],
            ['6.2','Sasaran Anti Penyuapan dan Perencanaan untuk Mencapainya','6'],

            // 7 Dukungan
            ['7','Dukungan',null],
            ['7.1','Sumber Daya','7'],
            ['7.2','Kompetensi','7'],
            ['7.2.1','Umum','7.2'],
            ['7.2.2','Proses Mempekerjakan','7.2'],
            ['7.3','Kepedulian dan Pelatihan','7'],
            ['7.4','Komunikasi','7'],
            ['7.5','Informasi Terdokumentasi','7'],
            ['7.5.1','Umum','7.5'],
            ['7.5.2','Membuat dan Memperbaharui','7.5'],
            ['7.5.3','Pengendalian Informasi Terdokumentasi','7.5'],

            // 8 Operasi
            ['8','Operasi',null],
            ['8.1','Perencanaan dan Pengendalian Operasi','8'],
            ['8.2','Uji Kelayakan','8'],
            ['8.3','Pengendalian Keuangan','8'],
            ['8.4','Pengendalian Non Keuangan','8'],
            ['8.5','Penerapan Pengendalian Anti Penyuapan yang Dikendalikan Organisasi dan Rekan Bisnisnya','8'],
            ['8.6','Komitmen Anti Penyuapan','8'],
            ['8.7','Hadiah, Kemurahan Hati, Sumbangan dan Keuntungan Serupa','8'],
            ['8.8','Mengelola Ketidakcukupan Pengendalian Anti Penyuapan','8'],
            ['8.9','Meningkatkan Kepedulian','8'],
            ['8.10','Investigasi dan Penanganan Penyuapan','8'],

            // 9 Evaluasi
            ['9','Evaluasi Kinerja',null],
            ['9.1','Pemantauan, Pengukuran, Analisis dan Evaluasi','9'],
            ['9.2','Audit Internal','9'],
            ['9.3','Tinjauan Manajemen','9'],
            ['9.3.1','Tinjauan Manajemen Puncak','9.3'],
            ['9.3.2','Tinjauan Dewan Pengarah','9.3'],
            ['9.4','Tinjauan Fungsi Kepatuhan Anti Penyuapan','9'],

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