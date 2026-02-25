<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Ltk extends Model
{
    use HasFactory;

    protected $fillable = [
        'nomor_lkt', 'tanggal', 'penerbit_1', 'penerbit_2', 'penerbit_3','penerbit_tambahan',
        'sumber', 'sumber_lainnya_text',
        'kepada', 'unit_kerja',
        'ketidaksesuaian', 'lokasi', 'bukti_objektif', 'inisial_auditor',
        'iso_9001_klausul', 'iso_14001_klausul', 'smk3_elemen', 'iso_45001_klausul',
        'lab_17025_klausul', 'iso_50001_klausul', 'smkp_minerba_elemen', 'iso_37001_elemen',
        'akar_penyebab', 'tindakan_perbaikan', 'auditee_nama', 'target_penyelesaian',
        'verifikasi_tindakan', 'status', 'kategori_temuan', 'tanggal_verifikasi',
        'verifikator_nama',
        'verifikator_inisial',
        'dilanjutkan_ke_ltk_no',
        'paraf_auditor', 
        'paraf_auditee',
         'paraf_penerbit',
         
    ];

    protected $casts = [
        'tanggal' => 'date',
        'target_penyelesaian' => 'date',
        'tanggal_verifikasi' => 'date',
        'penerbit_tambahan' => 'array', // Tambahkan ini agar otomatis dikonversi jadi array
    ];

    // CATATAN: Hapus fungsi di bawah jika Anda belum memindahkan Model Sp2a
    // public function sp2a()
    // {
    //    return $this->hasOne(Sp2a::class, 'ltk_id');
    // }
}