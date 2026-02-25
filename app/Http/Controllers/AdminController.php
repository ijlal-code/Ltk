<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class AdminController extends Controller
{
    /**
     * Helper untuk mengambil jumlah penerbit dari file JSON
     */
    private function getJumlahPenerbit()
    {
        if (Storage::disk('local')->exists('settings.json')) {
            $settings = json_decode(Storage::disk('local')->get('settings.json'), true);
            return $settings['jumlah_penerbit'] ?? 3;
        }
        return 3; // Default 3 jika file belum ada
    }

    /**
     * Tampilkan Halaman Settings Admin
     */
    public function settings()
    {
        $jumlahPenerbit = $this->getJumlahPenerbit();
        return view('admin.settings', compact('jumlahPenerbit'));
    }

    /**
     * Simpan Pengaturan Jumlah Penerbit
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'jumlah_penerbit' => 'required|integer|min:1'
        ]);
        
        $settings = [
            'jumlah_penerbit' => $request->jumlah_penerbit
        ];
        
        // Simpan ke file settings.json
        Storage::disk('local')->put('settings.json', json_encode($settings));
        
        return redirect()->route('admin.settings')->with('success', 'Jumlah form penerbit berhasil diatur menjadi ' . $request->jumlah_penerbit);
    }
}