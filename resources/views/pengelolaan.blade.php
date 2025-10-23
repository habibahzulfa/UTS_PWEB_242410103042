@extends('layouts.app')

@section('content')
<style>
    h2 {
        color: #232323;
        font-weight: 700;
    }

    .card {
        border: none;
        border-radius: 1rem;
        transition: all 0.3s ease;
        transform: translateY(0);
    }

    .card:hover {
        transform: translateY(-8px) scale(1.02);
    }

    .card-body h5 {
        color: #da68a7;
        font-weight: 600;
    }

    .card-body .price {
        color: #da68a7;
        font-weight: 700;
    }

    .content-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
    }
</style>

<div class="content-center text-center">
    <h2 class="text-main mb-3">Our Catalogue</h2>
    <p class="text-muted mb-5">Find your fave collection and make it yours.</p>

    <div class="row row-cols-1 row-cols-md-3 g-4">
        @foreach ($merch as $item)
        <div class="col">
            <div class="card h-100 shadow-sm">
                <img src="{{ $item['gambar'] }}" class="card-img-top" alt="{{ $item['nama'] }}">
                <div class="card-body text-center">
                    <h5 class="card-title">{{ $item['nama'] }}</h5>
                    <p class="card-text text-muted">{{ $item['deskripsi'] }}</p>
                    <p class="price">Rp{{ $item['harga'] }}</p>
                </div>
            </div>
        </div>
        @endforeach
    </div>
</div>
@endsection
