<?php

namespace App\Http\Controllers;

use App\Models\Iklan;
use App\Models\FotoBarang;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class IklanController extends Controller
{
    public function store(Request $request)
    {
        // 1. Validasi input
        $request->validate([
            'judul' => 'required',
            'harga' => 'required|numeric',
            'foto' => 'required', // Pastikan ada kiriman foto
            'foto.*' => 'image|mimes:jpeg,png,jpg|max:2048' // Validasi setiap foto
        ]);

        // 2. Mulai Transaksi (Sangat disarankan untuk Database Oracle)
        DB::beginTransaction();

        try {
            // A. Simpan Iklan
            $iklan = Iklan::create($request->all());

            // B. Simpan Foto jika ada
            if ($request->hasFile('foto')) {
                foreach ($request->file('foto') as $file) {
                    // Upload ke folder public/iklan
                    $namaFile = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/iklan'), $namaFile);

                    // Simpan ke database
                    FotoBarang::create([
                        'iklan_id' => $iklan->id,
                        'url_foto' => $namaFile
                    ]);
                }
            }

            // Commit jika semua sukses
            DB::commit();
            return redirect()->back()->with('success', 'Iklan dan foto berhasil diupload!');

        } catch (\Exception $e) {
            // Rollback jika ada error
            DB::rollBack();
            return redirect()->back()->with('error', 'Gagal menyimpan data: ' . $e->getMessage());
        }
    }
}