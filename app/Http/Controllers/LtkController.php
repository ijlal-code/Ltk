<?php

namespace App\Http\Controllers;

use App\Models\Ltk;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class LtkController extends Controller
{
    public function index(Request $request)
    {
        // Cek apakah diakses dari URL /admin/...
        $isAdmin = $request->is('admin*');
        $ltks = Ltk::latest()->get(); 
        return view('ltk.index', compact('ltks', 'isAdmin'));
    }

   // 1. TAMBAHKAN FUNGSI INI (Bisa diletakkan di bawah function index)
    private function getJumlahPenerbit()
    {
        if (Storage::disk('local')->exists('settings.json')) {
            $settings = json_decode(Storage::disk('local')->get('settings.json'), true);
            return $settings['jumlah_penerbit'] ?? 3;
        }
        return 3; // Default 3 jika file pengaturan belum ada
    }

    // 2. UBAH FUNCTION CREATE MENJADI SEPERTI INI
    public function create(Request $request)
    {
        $isAdmin = $request->is('admin*');
        $jumlahPenerbit = $this->getJumlahPenerbit(); // Ambil jumlah penerbit
        
        return view('ltk.create', compact('isAdmin', 'jumlahPenerbit'));
    }

    // 3. UBAH FUNCTION EDIT MENJADI SEPERTI INI
    public function edit(Request $request, $id)
    {
        $isAdmin = $request->is('admin*');
        $ltk = Ltk::findOrFail($id);
        $jumlahPenerbit = $this->getJumlahPenerbit(); // Ambil jumlah penerbit
        
        return view('ltk.edit', compact('ltk', 'isAdmin', 'jumlahPenerbit'));
    }

    public function store(Request $request)
    {
        $isAdmin = $request->is('admin*');
        
        $validatedData = $request->validate([
            'nomor_lkt' => 'required|unique:ltks,nomor_lkt',
            'tanggal' => 'required|date',
            'kepada' => 'required|string',
            'unit_kerja' => 'required|string',
            'ketidaksesuaian' => 'required|string',
            
            // Dibuat nullable agar bisa dikosongkan (diisi oleh Auditee nantinya)
            'akar_penyebab' => 'nullable|string',
            'tindakan_perbaikan' => 'nullable|string',
            'target_penyelesaian' => 'nullable|date',
            
            'penerbit_1' => 'nullable|string',
            'penerbit_2' => 'nullable|string',
            'penerbit_3' => 'nullable|string',
            
            // Validasi untuk fitur penambahan penerbit (Admin)
            'penerbit_tambahan' => 'nullable|array',
            'penerbit_tambahan.*' => 'nullable|string',
            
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
            
            // Validasi file gambar paraf (jika diupload via file)
            'paraf_auditor_file' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'paraf_auditee_file' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'paraf_penerbit_file' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan array penerbit tambahan jika ada
        $validatedData['penerbit_tambahan'] = $request->penerbit_tambahan ?? null;

        // Proses penyimpanan paraf (Auditor, Auditee, Penerbit)
        $validatedData['paraf_auditor'] = $this->processSignature($request, 'paraf_auditor');
        $validatedData['paraf_auditee'] = $this->processSignature($request, 'paraf_auditee');
        $validatedData['paraf_penerbit'] = $this->processSignature($request, 'paraf_penerbit');

        Ltk::create($validatedData);

        // Redirect disesuaikan apakah admin atau bukan
        if ($isAdmin) {
            return redirect()->route('admin.ltk.index')->with('success', 'LKT Berhasil dibuat dan disimpan (Mode Admin).');
        }
        return redirect()->route('ltk.index')->with('success', 'LKT Berhasil dibuat dan disimpan.');
    }

    // /**
    //  * Menampilkan Form Edit
    //  */
    // public function edit(Request $request, $id)
    // {
    //     $isAdmin = $request->is('admin*');
    //     $ltk = Ltk::findOrFail($id);
    //     return view('ltk.edit', compact('ltk', 'isAdmin'));
    // }

    /**
     * Update Data ke Database
     */
    public function update(Request $request, $id)
    {
        $isAdmin = $request->is('admin*');
        $ltk = Ltk::findOrFail($id);

        $validatedData = $request->validate([
            // Perhatikan: unique mengabaikan ID saat ini
            'nomor_lkt' => 'required|unique:ltks,nomor_lkt,' . $id, 
            'tanggal' => 'required|date',
            'kepada' => 'required|string',
            'unit_kerja' => 'required|string',
            
            'ketidaksesuaian' => 'required|string',
            
            // Dibuat nullable agar bisa dikosongkan/diupdate nanti
            'akar_penyebab' => 'nullable|string',
            'tindakan_perbaikan' => 'nullable|string',
            'target_penyelesaian' => 'nullable|date',

            'penerbit_1' => 'nullable|string',
            'penerbit_2' => 'nullable|string',
            'penerbit_3' => 'nullable|string',
            
            // Validasi untuk fitur penambahan penerbit (Admin)
            'penerbit_tambahan' => 'nullable|array',
            'penerbit_tambahan.*' => 'nullable|string',
            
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

            // Validasi file gambar paraf (jika diupload via file)
            'paraf_auditor_file' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'paraf_auditee_file' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'paraf_penerbit_file' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        // Simpan array penerbit tambahan jika ada
        $validatedData['penerbit_tambahan'] = $request->penerbit_tambahan ?? null;

        // Proses update penyimpanan paraf (timpa jika ada yang baru diupload/digambar)
        $validatedData['paraf_auditor'] = $this->processSignature($request, 'paraf_auditor', $ltk->paraf_auditor);
        $validatedData['paraf_auditee'] = $this->processSignature($request, 'paraf_auditee', $ltk->paraf_auditee);
        $validatedData['paraf_penerbit'] = $this->processSignature($request, 'paraf_penerbit', $ltk->paraf_penerbit);

        $ltk->update($validatedData);

        if ($isAdmin) {
            return redirect()->route('admin.ltk.index')->with('success', 'LKT Berhasil diperbarui (Mode Admin).');
        }
        return redirect()->route('ltk.index')->with('success', 'LKT Berhasil diperbarui.');
    }

    /**
     * Hapus Data
     */
    public function destroy(Request $request, $id)
    {
        $isAdmin = $request->is('admin*');
        $ltk = Ltk::findOrFail($id);

        // Hapus file fisik gambar paraf dari storage jika ada
        if ($ltk->paraf_auditor) Storage::disk('public')->delete($ltk->paraf_auditor);
        if ($ltk->paraf_auditee) Storage::disk('public')->delete($ltk->paraf_auditee);
        if ($ltk->paraf_penerbit) Storage::disk('public')->delete($ltk->paraf_penerbit);

        $ltk->delete();

        if ($isAdmin) {
            return redirect()->route('admin.ltk.index')->with('success', 'LKT Berhasil dihapus (Mode Admin).');
        }
        return redirect()->route('ltk.index')->with('success', 'LKT Berhasil dihapus.');
    }

    public function downloadPDF($id)
    {
        $ltk = Ltk::findOrFail($id);
        $pdf = Pdf::loadView('ltk.pdf', compact('ltk'));
        $pdf->setPaper('a4', 'portrait');
        return $pdf->download('LKT-' . $ltk->kepada . '.pdf');
    }

    /**
     * Fungsi helper untuk memproses gambar/canvas dari input form
     */
    private function processSignature(Request $request, $fieldName, $existingPath = null)
    {
        // 1. Jika pengguna mengupload file gambar dari tab 'Upload'
        if ($request->hasFile($fieldName . '_file')) {
            // Hapus file lama jika ada agar tidak menumpuk di storage
            if ($existingPath) {
                Storage::disk('public')->delete($existingPath);
            }
            // Simpan gambar baru ke folder storage/app/public/signatures
            return $request->file($fieldName . '_file')->store('signatures', 'public');
        }

        // 2. Jika pengguna menggambar langsung dari tab 'Gambar' (dikirim via canvas base64)
        if ($request->filled($fieldName . '_base64')) {
            $base64_image = $request->input($fieldName . '_base64');
            
            // Validasi format string base64 untuk image
            if (preg_match('/^data:image\/(\w+);base64,/', $base64_image)) {
                // Hilangkan header data:image/png;base64,
                $data = substr($base64_image, strpos($base64_image, ',') + 1);
                $data = base64_decode($data);
                
                // Beri nama unik agar tidak terjadi bentrok nama
                $fileName = 'signatures/' . Str::uuid() . '.png';
                
                Storage::disk('public')->put($fileName, $data);
                
                // Hapus file lama jika ada
                if ($existingPath) {
                    Storage::disk('public')->delete($existingPath);
                }
                
                return $fileName;
            }
        }

        // Jika tidak ada update baik dari file upload maupun canvas, biarkan path lama
        return $existingPath;
    }

    /**
     * Fitur Live Search / Autocomplete untuk Klausul ISO
     */
    public function searchClauses(Request $request)
    {
        $standardName = $request->query('standard');
        $search = $request->query('query');

        if (!$standardName || !$search) {
            return response()->json([]);
        }

        // Ambil data klausul dari database yang berelasi dengan nama standar
        $clauses = \Illuminate\Support\Facades\DB::table('clauses')
            ->join('standards', 'clauses.standard_id', '=', 'standards.id')
            // UBAH 'standards.name' MENJADI 'standards.code' ATAU CEK KEDUANYA
            ->where(function($q) use ($standardName) {
                $q->where('standards.code', $standardName)
                  ->orWhere('standards.name', $standardName);
            })
            ->where(function($q) use ($search) {
                $q->where('clauses.clause_number', 'LIKE', "%{$search}%")
                  ->orWhere('clauses.title', 'LIKE', "%{$search}%");
            })
            ->select('clauses.clause_number', 'clauses.title')
            ->limit(15)
            ->get();

        return response()->json($clauses);
    }
}