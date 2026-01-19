@extends('buah.layout')

@section('content')

<div class="text-center">
    <h1 class="page-title">Buah-Buahan Segar Hari Ini 🍎</h1>
    <p class="mb-5 fw-bold" style="font-size: 1.2rem;">Dipetik langsung dari kebun (boongan) hehe.</p>
</div>

<div class="row">
    @forelse($buahs as $item)
    <div class="col-md-3 mb-4">
        <div class="doodle-card">
            
            <div style="height: 200px; overflow: hidden; border-bottom: 2px solid #2D2D2D;">
                @if($item->image_url)
                    <img src="{{ asset($item->image_url) }}" alt="{{ $item->name }}" style="width: 100%; height: 100%; object-fit: cover;">
                @else
                    <div class="d-flex justify-content-center align-items-center h-100 bg-light">
                        <span>No Image 📷</span>
                    </div>
                @endif
            </div>

            <div class="p-3">
                <div class="d-flex justify-content-between align-items-start">
                    <h4 class="fw-bold m-0">{{ $item->name }}</h4>
                    <span class="doodle-btn" style="padding: 2px 10px; font-size: 0.7rem; background: var(--accent-pink); color: white;">
                        {{ $item->satuan }}
                    </span>
                </div>
                
                <div class="scribble-line" style="margin: 10px 0;"></div>

                <div class="d-flex justify-content-between align-items-center">
                    <h3 class="text-primary fw-bold m-0" style="color: var(--highlight-teal) !important;">
                        Rp {{ number_format($item->price) }}
                    </h3>
                    <small class="fw-bold">Stok: {{ $item->stok }}</small>
                </div>

                <button class="doodle-btn w-100 mt-3">
                    Beli Sekarang 🛒
                </button>
            </div>
        </div>
    </div>
    @empty
    <div class="col-12 text-center">
        <div class="doodle-card-wonky d-inline-block">
            <h3>Yah, Buahnya Habis! 😭</h3>
            <p>Coba minta admin input stok dulu gih.</p>
        </div>
    </div>
    @endforelse
</div>

@endsection