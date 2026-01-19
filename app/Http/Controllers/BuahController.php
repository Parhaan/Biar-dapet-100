<?php

namespace App\Http\Controllers;

use App\Models\Buah;
use Illuminate\Http\Request;

class BuahController extends Controller
{
    // 1. DASHBOARD (Tampilan Kartu-kartu buat Pembeli)
    public function dashboard()
    {
        $buahs = Buah::all();
        return view('buah.dashboard', compact('buahs'));
    }

    // 2. LISTING (Tabel Admin buat Edit/Hapus)
    public function listing()
    {
        $buahs = Buah::all();
        return view('buah.listing', compact('buahs'));
    }

    // 3. FORM (Tampilan Input Data Baru)
    public function create()
    {
        return view('buah.create');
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
            
            // 3. Pindahin file ke folder 'public/images/Buah'
            $file->move(public_path('images/Buah'), $filename);
            
            // 4. Simpan alamatnya ke database
            $validatedData['image_url'] = '/images/buah/' . $filename;
        } else {
            // Kalo gak upload, kasih gambar default (opsional)
            $validatedData['image_url'] = null;
        }

        // C. Simpan ke Database (Buang key 'image' karena kita pakainya 'image_url')
        unset($validatedData['image']); // Hapus raw file dari array data
        
        Buah::create($validatedData);

        // D. Balik ke Listing dengan pesan sukses
        return redirect('/buah/listing')->with('success', 'Mantap! Buah berhasil ditambahkan!');
    }

    // 5. HAPUS DATA
    public function destroy($id)
    {
        $Buah = Buah::findOrFail($id);
        
        // (Opsional) Hapus juga file gambarnya dari folder biar hemat storage
        if ($Buah->image_url && file_exists(public_path($Buah->image_url))) {
            unlink(public_path($Buah->image_url));
        }

        $Buah->delete();
        return redirect('/buah/listing')->with('success', 'Data Buah dihapus!');
    }
}