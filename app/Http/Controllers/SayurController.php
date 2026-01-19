<?php

namespace App\Http\Controllers;

use App\Models\Sayur;
use Illuminate\Http\Request;

class SayurController extends Controller
{
    // 1. DASHBOARD (Tampilan Kartu-kartu buat Pembeli)
    public function dashboard()
    {
        $sayurs = Sayur::all();
        return view('sayur.dashboard', compact('sayurs'));
    }

    // 2. LISTING (Tabel Admin buat Edit/Hapus)
    public function listing()
    {
        $sayurs = Sayur::all();
        return view('sayur.listing', compact('sayurs'));
    }

    // 3. FORM (Tampilan Input Data Baru)
    public function create()
    {
        return view('sayur.create');
    }

    // 4. PROSES SIMPAN (Termasuk Upload Gambar)
    public function store(Request $request)
    {
        // A. Validasi dulu biar gak error
        $validatedData = $request->validate([
            'name'      => 'required|max:255',
            'price'     => 'required|numeric',
            'stok'      => 'required|numeric',
            'satuan'    => 'required', // Misal: "Ikat", "Kg"
            'image'     => 'nullable|image|mimes:jpeg,png,jpg|max:2048', // Wajib file gambar, max 2MB
        ]);

        // B. Logika Upload Gambar (Kalo user upload foto)
        if ($request->hasFile('image')) {
            // 1. Ambil filenya
            $file = $request->file('image');
            
            // 2. Bikin nama unik (biar gak bentrok kalo nama file sama)
            // Contoh hasil: 1709882_bayam.jpg
            $filename = time() . '_' . $file->getClientOriginalName();
            
            // 3. Pindahin file ke folder 'public/images/sayur'
            $file->move(public_path('images/sayur'), $filename);
            
            // 4. Simpan alamatnya ke database
            $validatedData['image_url'] = '/images/sayur/' . $filename;
        } else {
            // Kalo gak upload, kasih gambar default (opsional)
            $validatedData['image_url'] = null;
        }

        // C. Simpan ke Database (Buang key 'image' karena kita pakainya 'image_url')
        unset($validatedData['image']); // Hapus raw file dari array data
        
        Sayur::create($validatedData);

        // D. Balik ke Listing dengan pesan sukses
        return redirect('/sayur/listing')->with('success', 'Mantap! Sayur berhasil ditambahkan!');
    }

    // 5. HAPUS DATA
    public function destroy($id)
    {
        $sayur = Sayur::findOrFail($id);
        
        // (Opsional) Hapus juga file gambarnya dari folder biar hemat storage
        if ($sayur->image_url && file_exists(public_path($sayur->image_url))) {
            unlink(public_path($sayur->image_url));
        }

        $sayur->delete();
        return redirect('/sayur/listing')->with('success', 'Data sayur dihapus!');
    }
}