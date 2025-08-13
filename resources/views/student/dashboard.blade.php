@extends('layouts.student')

@section('content')
<div class="container mt-5">
    <h3 class="mb-4">Welcome, {{ Auth::user()->name }}</h3>

    <!-- LESSONS SECTION -->
    <h4>📚 Lessons for Your Grade</h4>
    @if($lessons->count())
        <div class="row">
            @foreach($lessons as $lesson)
                <div class="col-md-4">
                    <div class="card mb-3">
                        <div class="card-body">
                            <h5 class="card-title">{{ $lesson->title }}</h5>
                            <p class="card-text">{{ Str::limit($lesson->description, 80) }}</p>
                            <a href="{{ asset('storage/' . $lesson->file_path) }}" class="btn btn-primary" target="_blank">View PDF</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No lessons available for your grade yet.</p>
    @endif

    <hr>

    <!-- GAMES SECTION -->
    <div>
        <h4>🎮 Games for Your Grade</h4>
        @if($games->count())
            <div class="row">
                @foreach($games as $game)
                    <div class="col-md-4">
                        <div class="card mb-3">
                            <div class="card-body">
                                <h5 class="card-title">{{ $game->title }}</h5>
                                <p class="card-text">{{ Str::limit($game->description, 80) }}</p>
                                <a href="{{ asset('storage/' . $game->file_path) }}" class="btn btn-success" target="_blank">Play Game</a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @else
            <p>No games available for your grade yet.</p>
        @endif
    </div>
</div>
@endsection
