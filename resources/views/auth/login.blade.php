@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card bg-secondary text-light shadow">
            <div class="card-body">
                <h4 class="mb-3 text-center text-primary">Login</h4>
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <form method="POST" action="{{route('log-in')}}">
                    @csrf
                    @method('POST')
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control bg-dark text-light border-0" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control bg-dark text-light border-0" required>
                    </div>
                    <button class="btn btn-primary w-100">Login</button>
                </form>
                <p class="mt-3 text-center">Belum punya akun? <a href="/register" class="text-info">Daftar</a></p>
            </div>
        </div>
    </div>
</div>
@endsection
