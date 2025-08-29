@extends('layouts.app')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h3 class="text-light">Daftar Story</h3>
    <a href="{{ route('stories.create') }}" class="btn btn-primary">+ Tambah Story</a>
</div>

<div class="row">
    @forelse($stories as $story)
        <div class="col-md-4 mb-4">
            <div class="card bg-dark text-light shadow h-100">
                <img src="{{ $story['photoUrl'] }}" class="card-img-top" alt="story">
                <div class="card-body">
                    <h5 class="text-info">{{ $story['name'] }}</h5>
                    <p>{{ Str::limit($story['description'], 80) }}</p>
                    <small class="text-muted">
                        {{ \Carbon\Carbon::parse($story['createdAt'])->diffForHumans() }}
                    </small>
                </div>
            </div>
        </div>
    @empty
        <p class="text-light">Belum ada story.</p>
    @endforelse
</div>
@endsection
