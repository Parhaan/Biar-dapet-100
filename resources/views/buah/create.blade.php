@extends('buah.layout')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-8">
        
        <h1 class="page-title text-center w-100">Input Buah-Buahan Baru</h1>

        <div class="doodle-card-wonky">
            
            <form action="/buah/simpan" method="POST" enctype="multipart/form-data">
                @csrf <h3 class="mt-2"><span class="highlight-text">Info Produk</span></h3>
                <div class="row mb-3">
                    <div class="col-md-8">
                        <label class="fw-bold">Nama Buah</label>
                        <input type="text" name="name" class="doodle-input" placeholder="Misal: Apel Merah" required>
                    </div>
                    <div class="col-md-4">
                        <label class="fw-bold">Satuan</label>
                        <select name="satuan" class="doodle-input doodle-select">
                            <option value="Ikat">Ikat</option>
                            <option value="Kg">Kg</option>
                            <option value="Ons">Ons</option>
                            <option value="Pcs">Pcs</option>
                            <option value="Bungkus">Bungkus</option>
                        </select>
                    </div>
                </div>

                <div class="scribble-line"></div>

                <h3 class="mt-2"><span class="highlight-text" style="background: var(--alert-yellow);">Gudang & Harga</span></h3>
                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="fw-bold">Harga (Rp)</label>
                        <input type="number" name="price" class="doodle-input" placeholder="3000" min="0" required>
                    </div>
                    <div class="col-md-6">
                        <label class="fw-bold">Stok Awal</label>
                        <input type="number" name="stok" class="doodle-input" placeholder="10" min="1" required>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="fw-bold">Foto Buah-Buahan</label>
                    <div class="doodle-file-upload">
                        <input type="file" name="image" class="form-control" accept="image/*">
                        <small class="text-muted">Format: JPG, PNG (Max 2MB)</small>
                    </div>
                </div>

                <div class="text-center mt-4">
                    <button type="submit" class="doodle-btn doodle-btn-primary btn-lg">
                        Simpan ke Database 💾
                    </button>
                    <br>
                    <a href="/buah/listing" class="text-muted mt-3 d-inline-block text-decoration-none">Batal</a>
                </div>

            </form>
        </div>
    </div>
</div>
@endsection