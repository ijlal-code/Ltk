<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class ISO9001Seeder extends Seeder
{
    public function run(): void
    {
        $now = Carbon::now();

        $standardId = DB::table('standards')->insertGetId([
            'code' => 'ISO 9001:2015',
            'name' => 'Quality Management System',
            'created_at' => $now,
            'updated_at' => $now,
        ]);

        $clauses = [

            ['1','Ruang Lingkup',null],
            ['2','Acuan Normatif',null],
            ['3','Istilah dan Definisi',null],

            // 4
            ['4','Konteks Organisasi',null],
            ['4.1','Memahami Organisasi dan Konteksnya','4'],
            ['4.2','Memahami Kebutuhan dan Harapan Pihak yang Berkepentingan','4'],
            ['4.3','Menentukan Ruang Lingkup Sistem Manajemen Mutu','4'],
            ['4.4','Sistem Manajemen Mutu dan Proses','4'],

            // 5
            ['5','Kepemimpinan',null],
            ['5.1','Kepemimpinan dan Komitmen','5'],
            ['5.1.1','Umum','5.1'],
            ['5.1.2','Fokus Pelanggan','5.1'],
            ['5.2','Kebijakan',null],
            ['5.2.1','Menetapkan Kebijakan Mutu','5.2'],
            ['5.2.2','Mengkomunikasikan Kebijakan Mutu','5.2'],
            ['5.3','Peran, Tanggung Jawab dan Wewenang Organisasi','5'],

            // 6
            ['6','Perencanaan',null],
            ['6.1','Tindakan Untuk Mengatasi Risiko dan Peluang','6'],
            ['6.2','Sasaran Mutu dan Perencanaan Untuk Mencapainya','6'],
            ['6.3','Perencanaan Perubahan','6'],

            // 7
            ['7','Dukungan',null],
            ['7.1','Sumber Daya','7'],
            ['7.1.1','Umum','7.1'],
            ['7.1.2','Orang','7.1'],
            ['7.1.3','Infrastruktur','7.1'],
            ['7.1.4','Lingkungan Pengoperasian Proses','7.1'],
            ['7.1.5','Sumber Daya Pemantauan dan Pengukuran','7.1'],
            ['7.1.5.1','Umum','7.1.5'],
            ['7.1.5.2','Ketertelusuran Pengukuran','7.1.5'],
            ['7.1.6','Pengetahuan Organisasi','7.1'],
            ['7.2','Kompetensi','7'],
            ['7.3','Kesadaran','7'],
            ['7.4','Komunikasi','7'],
            ['7.5','Informasi Terdokumentasi','7'],
            ['7.5.1','Umum','7.5'],
            ['7.5.2','Membuat dan Memperbaharui','7.5'],
            ['7.5.3','Pengendalian Informasi yang Didokumentasikan','7.5'],

            // 8
            ['8','Operasi',null],
            ['8.1','Perencanaan dan Pengendalian Operasional','8'],
            ['8.2','Persyaratan untuk Produk dan Jasa','8'],
            ['8.2.1','Komunikasi Pelanggan','8.2'],
            ['8.2.2','Menentukan Persyaratan untuk Produk dan Jasa','8.2'],
            ['8.2.3','Tinjauan Persyaratan Produk dan Jasa','8.2'],
            ['8.2.4','Perubahan Persyaratan untuk Produk dan Jasa','8.2'],
            ['8.3','Desain dan Pengembangan Produk dan Jasa','8'],
            ['8.3.1','Umum','8.3'],
            ['8.3.2','Perencanaan Desain dan Pengembangan','8.3'],
            ['8.3.3','Input Desain dan Pengembangan','8.3'],
            ['8.3.4','Kontrol Desain dan Pengembangan','8.3'],
            ['8.3.5','Output Desain dan Pengembangan','8.3'],
            ['8.3.6','Perubahan Desain dan Pengembangan','8.3'],
            ['8.4','Pengendalian Proses Penyedia Eksternal Produk dan Jasa','8'],
            ['8.4.1','Umum','8.4'],
            ['8.4.2','Jenis dan Jangkauan Pengendalian','8.4'],
            ['8.4.3','Informasi Untuk Penyedia Eksternal','8.4'],
            ['8.5','Produksi dan Penyedia Jasa','8'],
            ['8.5.1','Pengendalian Produksi dan Penyedia Jasa','8.5'],
            ['8.5.2','Identifikasi dan Mampu Telusur','8.5'],
            ['8.5.3','Properti Milik Pelanggan atau Penyedia Eksternal','8.5'],
            ['8.5.4','Pengawetan','8.5'],
            ['8.5.5','Kegiatan Pasca Penyerahan','8.5'],
            ['8.5.6','Pengendalian Perubahan','8.5'],
            ['8.6','Pelepasan/Rilis Produk dan Jasa','8'],
            ['8.7','Pengendalian Output yang Tidak Sesuai','8'],

            // 9
            ['9','Evaluasi Kinerja',null],
            ['9.1','Pemantauan, Pengukuran, Analisis dan Evaluasi','9'],
            ['9.1.1','Umum','9.1'],
            ['9.1.2','Kepuasan Pelanggan','9.1'],
            ['9.1.3','Analisis dan Evaluasi','9.1'],
            ['9.2','Internal Audit','9'],
            ['9.3','Tinjauan Manajemen','9'],
            ['9.3.1','Umum','9.3'],
            ['9.3.2','Input Tinjauan Manajemen','9.3'],
            ['9.3.3','Output Tinjauan Manajemen','9.3'],

            // 10
            ['10','Perbaikan',null],
            ['10.1','Umum','10'],
            ['10.2','Ketidaksesuaian dan Tindakan Korektif','10'],
            ['10.3','Perbaikan Secara Terus Menerus','10'],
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