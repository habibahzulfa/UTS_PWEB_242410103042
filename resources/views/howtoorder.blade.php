@extends('layouts.app')

@section('content')
<style>
    h2 {
        color: #232323;
        font-weight: 700;
    }

    .list-group-item {
        border: none;
        background-color: #fff;
        color: #333;
    }

    .col-md-6 {
        background-color: #ffffffcc;
        animation: fadeIn 0.6s ease-in-out;
    }
</style>

<div class="col-md-6 mx-auto p-4 rounded shadow-sm mt-5">
    <h2 class="text-center mb-2">Order Guide</h2>
    <p class="text-muted text-center">Read and follow the guide below to claim your merch.</p>

    <ol class="list-group list-group-numbered mb-4">
        <li class="list-group-item">Pick your favorite merch from our catalog</li>
        <li class="list-group-item">Write down the name of the item you want.</li>
        <li class="list-group-item">Tap the button below to chat with our admin.</li>
        <li class="list-group-item">Complete your payment as directed by the admin.</li>
    </ol>

    <div class="text-center">
        <a href="https://wa.me/62812345678" target="_blank" class="btn btn-primary">
            Buy Now
        </a>
    </div>
</div>
@endsection
