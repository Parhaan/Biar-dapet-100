@extends('sayur.layout')

@section('content')

<div class="row justify-content-center">
    <div class="col-md-10">
        
        <h1 class="page-title">Listing Data Sayur (Admin)</h1>

        <div class="text-end mb-3">
            <a href="/sayur/tambah" class="doodle-btn doodle-btn-primary">
                + Tambah Sayur Baru
            </a>
        </div>

        <div class="doodle-table-wrapper">
            <table class="doodle-table">
                <thead>
                    <tr>
                        <th>No</th>
                        <th>Foto</th>
                        <th>Nama Sayur</th>
                        <th>Harga</th>
                        <th>Stok</th>
                        <th>Satuan</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($sayurs as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>
                            @if($item->image_url)
                                <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" style="width: 60px; height: 60px; object-fit: cover; border-radius: 50%; border: 2px solid #2D2D2D;">
                            @else
                                <span class="text-muted small">No Image</span>
                            @endif
                        </td>
                        <td>{{ $item->name }}</td>
                        <td>Rp {{ number_format($item->price) }}</td>
                        <td>
                            @if($item->stok < 5)
                                <span class="text-danger fw-bold">{{ $item->stok }} (Sekarat!)</span>
                            @else
                                {{ $item->stok }}
                            @endif
                        </td>
                        <td>{{ $item->satuan }}</td>
                        <td>
                            <a href="/sayur/hapus/{{ $item->id }}" 
                               class="doodle-btn doodle-btn-danger" 
                               style="padding: 5px 15px; font-size: 0.8rem;"
                               onclick="return confirm('Yakin mau hapus {{ $item->name }}?')">
                                Hapus 🗑️
                            </a>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="7" class="text-center py-4">
                            <em>Belum ada data sayur. Yuk input dulu!</em>
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

    </div>
</div>
@endsection