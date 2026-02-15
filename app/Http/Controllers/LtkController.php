<?php

namespace App\Http\Controllers;

use App\Models\Ltk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class LtkController extends Controller
{
    public function index()
    {
        $ltks = Ltk::latest()->get(); 
        return view('ltk.index', compact('ltks'));
    }

    public function create()
    {
        return view('ltk.create');
    }

    public function store(Request $request)
    {
        $validatedData = $request->validate([
            'nomor_lkt' => 'required|unique:ltks,nomor_lkt',
            'tanggal' => 'required|date',
            'kepada' => 'required|string',
            'unit_kerja' => 'required|string',
            'ketidaksesuaian' => 'required|string',
            'akar_penyebab' => 'required|string',
            'tindakan_perbaikan' => 'required|string',
            'target_penyelesaian' => 'required|date',
            'penerbit_1' => 'nullable|string',
            'penerbit_2' => 'nullable|string',
            'penerbit_3' => 'nullable|string',
            'sumber' => 'nullable|string',
            'sumber_lainnya_text' => 'nullable|string',
            'lokasi' => 'nullable|string',
            'bukti_objektif' => 'nullable|string',
            'inisial_auditor' => 'nullable|string',
            'iso_9001_klausul' => 'nullable|string',
            'iso_14001_klausul' => 'nullable|string',
            'smk3_elemen' => 'nullable|string',
            'iso_45001_klausul' => 'nullable|string',
            'lab_17025_klausul' => 'nullable|string',
            'iso_50001_klausul' => 'nullable|string',
            'smkp_minerba_elemen' => 'nullable|string',
            'iso_37001_elemen' => 'nullable|string',
            'auditee_nama' => 'nullable|string',
            'verifikasi_tindakan' => 'nullable|string',
            'status' => 'nullable|string',
            'kategori_temuan' => 'nullable|string',
            'tanggal_verifikasi' => 'nullable|date',
            'verifikator_nama' => 'nullable|string',
            'verifikator_inisial' => 'nullable|string',
            'dilanjutkan_ke_ltk_no' => 'nullable|string',
        ]);

        Ltk::create($validatedData);

        return redirect()->route('ltk.index')->with('success', 'LKT Berhasil dibuat dan disimpan.');
    }

    /**
     * Menampilkan Form Edit
     */
    public function edit($id)
    {
        $ltk = Ltk::findOrFail($id);
        return view('ltk.edit', compact('ltk'));
    }

    /**
     * Update Data ke Database
     */
    public function update(Request $request, $id)
    {
        $ltk = Ltk::findOrFail($id);

        $validatedData = $request->validate([
            // Perhatikan: unique mengabaikan ID saat ini
            'nomor_lkt' => 'required|unique:ltks,nomor_lkt,' . $id, 
            'tanggal' => 'required|date',
            'kepada' => 'required|string',
            'unit_kerja' => 'required|string',
            
            'ketidaksesuaian' => 'required|string',
            'akar_penyebab' => 'required|string',
            'tindakan_perbaikan' => 'required|string',
            'target_penyelesaian' => 'required|date',

            'penerbit_1' => 'nullable|string',
            'penerbit_2' => 'nullable|string',
            'penerbit_3' => 'nullable|string',
            
            'sumber' => 'nullable|string',
            'sumber_lainnya_text' => 'nullable|string',
            
            'lokasi' => 'nullable|string',
            'bukti_objektif' => 'nullable|string',
            'inisial_auditor' => 'nullable|string',

            'iso_9001_klausul' => 'nullable|string',
            'iso_14001_klausul' => 'nullable|string',
            'smk3_elemen' => 'nullable|string',
            'iso_45001_klausul' => 'nullable|string',
            'lab_17025_klausul' => 'nullable|string',
            'iso_50001_klausul' => 'nullable|string',
            'smkp_minerba_elemen' => 'nullable|string',
            'iso_37001_elemen' => 'nullable|string',

            'auditee_nama' => 'nullable|string',
            'verifikasi_tindakan' => 'nullable|string',
            'status' => 'nullable|string',
            'kategori_temuan' => 'nullable|string',
            'tanggal_verifikasi' => 'nullable|date',
            'verifikator_nama' => 'nullable|string',
            'verifikator_inisial' => 'nullable|string',
            
            'dilanjutkan_ke_ltk_no' => 'nullable|string',
        ]);

        $ltk->update($validatedData);

        return redirect()->route('ltk.index')->with('success', 'LKT Berhasil diperbarui.');
    }

    /**
     * Hapus Data
     */
    public function destroy($id)
    {
        $ltk = Ltk::findOrFail($id);
        $ltk->delete();

        return redirect()->route('ltk.index')->with('success', 'LKT Berhasil dihapus.');
    }

    public function downloadPDF($id)
    {
        $ltk = Ltk::findOrFail($id);
        $pdf = Pdf::loadView('ltk.pdf', compact('ltk'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('LKT-' . $ltk->nomor_lkt . '.pdf');
    }
}