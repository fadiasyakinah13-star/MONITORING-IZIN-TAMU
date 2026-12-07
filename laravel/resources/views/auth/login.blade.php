@extends('layouts.guest')
@section('title', 'Masuk')

@section('content')
    <section class="auth-shell">
        <div class="card auth-card">
            <div class="card-body">
                <span class="auth-mark" aria-hidden="true">⌂</span>
                <h1>Masuk sistem</h1>
                <p class="auth-subtitle">Gunakan akun petugas untuk mengelola kunjungan.</p>

                @if($errors->any())
                    <div class="alert alert-danger">{{ $errors->first() }}</div>
                @endif

                <form method="post" action="{{ route('login') }}">
                    @csrf
                    <label class="form-label" for="username">Username</label>
                    <input id="username" class="form-control mb-3" name="username" value="{{ old('username') }}" required autofocus>
                    <label class="form-label" for="password">Password</label>
                    <input id="password" type="password" class="form-control mb-3" name="password" required>
                    <button class="btn btn-primary w-100">Masuk</button>
                </form>
            </div>
        </div>
    </section>
@endsection
