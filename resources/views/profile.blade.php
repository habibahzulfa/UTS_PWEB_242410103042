@extends('layouts.app')

@section('content')
<style>
    h2.text-primary {
        color: #da68a7 !important;
        font-weight: 700;
    }

    .profile-icon {
        width: 100px;
        height: 100px;
        border-radius: 50%;
        object-fit: cover;
        margin-bottom: 15px;
        border: 3px solid #da68a7;
    }

    .profile-container {
        text-align: center;
        background-color: #ffffffcc;
        animation: fadeIn 0.6s ease-in-out;
    }

    .list-group-item {
        border: none;
        background-color: #fff;
        color: #333;
    }
</style>

<div class="col-md-6 mx-auto p-4 rounded shadow-sm profile-container">
    <img
        src="https://ui-avatars.com/api/?name={{ urlencode($username ?? 'User') }}&background=da68a7&color=fff&size=100"
        alt="Profile Icon"
        class="profile-icon"
    >

    <h2 class="text-center text-primary mb-1">Profile</h2>

    <p class="text-center mb-4">
        Halo, <strong>{{ $username ?? 'User' }}</strong>!
    </p>

    <ul class="list-group mb-4 text-start">
        <li class="list-group-item"><strong>Name:</strong> {{ $profile['nama'] }}</li>
        <li class="list-group-item"><strong>Fandom:</strong> {{ $profile['fandom'] }}</li>
        <li class="list-group-item"><strong>Bio:</strong> {{ $profile['bio'] }}</li>
    </ul>

    <div class="text-center">
        <a href="{{ route('logout') }}" class="btn btn-danger w-100">Logout</a>
    </div>
</div>
@endsection
