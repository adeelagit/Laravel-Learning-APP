@extends('layouts.student')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4 p-2">Games</h2>

    @if($games->count())
    @php
        /* Gradient background variations */
        $gradients = [
            'linear-gradient(135deg, #43cea2, #185a9d)',
            'linear-gradient(135deg, #00c6ff, #0072ff)',
            'linear-gradient(135deg, #ff512f, #dd2476)',
            'linear-gradient(135deg, #ff7e5f, #feb47b)',
            'linear-gradient(135deg, #f7971e, #ffd200)',

            'linear-gradient(135deg, #1d4350, #a43931)',
        ];
    @endphp

    <div class="row g-4">
        @foreach($games as $index => $game)
            <div class="col-md-4 col-sm-6">
                <div class="card game-card shadow-sm text-white" 
                     style="background: {{ $gradients[$index % count($gradients)] }}; border-radius: 15px; height: 100%;">
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $game->title }}</h5>
                        <p class="card-text text-truncate" style="max-height: 60px; overflow: hidden;">
                            {{ $game->description }}
                        </p>
                        <a href="{{ $game->game_url }}" target="_blank" class="btn btn-light btn-md mt-auto">Play</a>
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@else
    <p class="text-muted">No games available yet.</p>
@endif

</div>
@endsection
