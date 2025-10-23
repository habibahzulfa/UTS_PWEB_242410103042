@extends('layouts.app')

@section('content')
<style>
    .login-title {
        color: #da68a7 !important;
    }
</style>

<div class="d-flex justify-content-center align-items-center"
     style="min-height: 100vh; background: linear-gradient(135deg, #ff9ac4, #a5b4fc);">

    <div class="row bg-white shadow rounded overflow-hidden"
         style="width: 850px; min-height: 420px;">

        <div class="col-md-6 d-flex flex-column justify-content-center align-items-center text-white text-center position-relative p-4"
             style="background-image: url('{{ asset('assets/download.jpeg') }}');
                    background-size: cover;
                    background-position: center;
                    color: white;">

            <div class="position-absolute top-0 start-0 w-100 h-100" style="background: rgba(0, 0, 0, 0.5);"></div>

            <div class="position-relative z-1 px-3">
                <h2 class="fw-bold mb-3">Klootz</h2>
                <p style="font-size: 0.95rem;">
                    Discover adorable and exclusive <strong>fanmade K-Pop merchandise.</strong> yang lucu dan eksklusif.
                    Pick your favorites and express your support for the idols you love!
                </p>
            </div>
        </div>

        <div class="col-md-6 d-flex flex-column justify-content-center p-5">
            <h3 class="text-center mb-4 fw-bold login-title">Login</h3>

            @if (session('error'))
                <div class="alert alert-danger">
                    {{ session('error') }}
                </div>
            @endif

            <form action="{{ route('processLogin') }}" method="POST">
                @csrf
                <div class="mb-3">
                    <label for="username" class="form-label">Username</label>
                    <input type="text" name="username" id="username" class="form-control" required>
                </div>

                <div class="mb-3">
                    <label for="password" class="form-label">Password</label>
                    <input type="password" name="password" id="password" class="form-control" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 mt-2">Login</button>
            </form>
        </div>
    </div>
</div>
@endsection
