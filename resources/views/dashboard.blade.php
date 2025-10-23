@extends('layouts.app')

@section('content')
<style>
    .text-main {
        color: #232323 !important;
        font-weight: 700;
    }

    .text-pastel-pink {
        color: #da68a7 !important;
    }

    .content-center {
        display: flex;
        flex-direction: column;
        align-items: center;
        justify-content: center;
        min-height: calc(100vh - 100px);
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
</style>

<div class="content-center text-center">
    <h2 class="text-main mb-3">Welcome, {{ $username ?? request('username') ?? 'Pengunjung' }}!</h2>
    <p class="text-muted">Find all your must-have K-Pop fanmade merch in one place.</p>

    <div class="row justify-content-center g-4 mt-4">
        <div class="col-12 col-md-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-pastel-pink">Catalogue</h5>
                    <p class="card-text">View our complete range of merch products.</p>
                    <a href="{{ route('pengelolaan', ['username' => $username ?? request('username')]) }}" class="btn btn-primary">View Catalogue</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-pastel-pink">How to Order</h5>
                    <p class="card-text">Choose your favorite merch and place your order!</p>
                    <a href="{{ route('howtoorder', ['username' => $username ?? request('username')]) }}" class="btn btn-primary">Create Order</a>
                </div>
            </div>
        </div>

        <div class="col-12 col-md-5">
            <div class="card h-100 shadow-sm">
                <div class="card-body">
                    <h5 class="card-title text-pastel-pink">Profile</h5>
                    <p class="card-text">Manage your account details.</p>
                    <a href="{{ route('profile', ['username' => $username ?? request('username')]) }}" class="btn btn-primary">View Profile</a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
