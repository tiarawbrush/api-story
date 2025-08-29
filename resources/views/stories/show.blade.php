@extends('layouts.app')

@section('content')
<div class="card bg-dark text-light shadow">
    <img src="{{ $story['photoUrl'] }}" class="card-img-top" alt="story">
    <div class="card-body">
        <h4 class="text-info">{{ $story['name'] }}</h4>
        <p>{{ $story['description'] }}</p>
        <small class="text-muted">ID: {{ $story['id'] }}</small>
    </div>
</div>
@endsection
