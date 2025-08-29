@extends('layouts.app')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-4">
        <div class="card bg-secondary text-light shadow">
            <div class="card-body">
                <h4 class="mb-3 text-center text-primary">Register</h4>

                @if($errors->any())
                    <div class="alert alert-danger">
                        <ul class="mb-0">
                            @foreach($errors->all() as $err)
                                <li>{{ $err }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <form method="POST" action="/register">
                    @csrf
                    <div class="mb-3">
                        <label>Nama</label>
                        <input type="text" name="name" class="form-control bg-dark text-light border-0" required>
                    </div>
                    <div class="mb-3">
                        <label>Email</label>
                        <input type="email" name="email" class="form-control bg-dark text-light border-0" required>
                    </div>
                    <div class="mb-3">
                        <label>Password</label>
                        <input type="password" name="password" class="form-control bg-dark text-light border-0" required>
                    </div>
                    <div class="mb-3">
                        <label>Konfirmasi Password</label>
                        <input type="password" name="password_confirmation" class="form-control bg-dark text-light border-0" required>
                    </div>
                    <button class="btn btn-primary w-100">Register</button>
                </form>

                <p class="mt-3 text-center">
                    Sudah punya akun? <a href="/" class="text-info">Login</a>
                </p>
            </div>
        </div>
    </div>
</div>
@endsection
