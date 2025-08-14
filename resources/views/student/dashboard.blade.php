@extends('layouts.student')

@section('content')
    <!-- Welcome Banner -->
    <div class="welcome-banner text-white py-5 px-4 mb-5">
        <div class="container">
            <div class="row align-items-center">
                <!-- Left -->
                <div class="col-lg-8">
                    <h1 class="fw-bold mb-3 welcome-heading">
                        Welcome back, {{ Auth::user()->name }} 👋
                    </h1>
                    <p class="lead welcome-subtext">
                        Continue learning your lessons or enjoy some fun educational games!
                    </p>
                    <a href="{{ route('student.lessons.index') }}" class="btn btn-light btn-lg mt-3 shadow-sm">
                        <i class="bi bi-play-circle-fill me-2"></i> Start Learning
                    </a>
                </div>

                <!-- Right -->
                <div class="col-lg-4 text-center mt-4 mt-lg-0">
                    <i class="bi bi-mortarboard-fill display-1 banner-icon"></i>
                </div>
            </div>
        </div>
    </div>

    <div>
        <h4 class="mt-4">📌 Topic-wise Quiz Progress</h4>
        @forelse($topicProgress as $tp)
            <div class="mb-3">
                <strong>{{ $tp['topic']->title ?? 'Unknown Topic' }}</strong>
                <div class="progress" style="height: 20px;">
                    <div class="progress-bar" role="progressbar"
                        style="width: {{ $tp['percent'] }}%;"
                        aria-valuenow="{{ $tp['percent'] }}" aria-valuemin="0" aria-valuemax="100">
                        {{ $tp['percent'] }}%
                    </div>
                </div>
                <small>{{ $tp['completed'] }} / {{ $tp['total'] }} quizzes completed</small>
            </div>
            @empty
                <p>No topics available.</p>
        @endforelse
    </div>

    <!-- Split Layout: Lessons & Games -->
    <div class="container-fluid py-5">
        <div class="row g-4">
            <!-- Left Column: Latest Lessons -->
            <div class="col-lg-8">
                <div class="card shadow-sm rounded-3 border-0 mb-4 latest-lessons-card">
                    <div class="card-body">
                        <h3 class="fw-bold mb-4">
                            📚 Lessons
                            <span class="badge bg-danger ms-2 badge-new">New</span>
                        </h3>
                        @if($latestLessons->count())
                            <div class="row g-4">
                                @foreach($latestLessons as $lesson)
                                    <div class="col-md-4">
                                        <div class="card lesson-card h-100 border-0 shadow-md text-center p-3">
                                            <!-- Static Icon -->
                                            <div class="lesson-icon mb-3">
                                                <i class="bi bi-journal-text display-1 text-primary"></i>
                                            </div>

                                            <!-- Content -->
                                            <div class="card-body">
                                                <h5 class="card-title fw-bold">{{ $lesson->title }}</h5>
                                                @if(!empty($lesson->skillType->name))
                                                    <p>Skill Type: {{ $lesson->skillType->name}}</p>
                                                @endif
                                                <a href="{{ asset('storage/'.$lesson->file_path) }}"  target="_blank" class="btn btn-primary w-100">
                                                    <i class="bi bi-play-fill me-1"></i> View Lesson
                                                </a>
                                            </div>

                                            <!-- Footer -->
                                            <div class="card-footer text-muted small text-end">
                                                {{ $lesson->created_at->diffForHumans() }}
                                            </div>
                                        </div>
                                    </div>

                                @endforeach
                            </div>
                        @else
                            <p class="text-muted fst-italic">No lessons available yet.</p>
                        @endif
                    </div>
                </div>
            </div>

            <!-- Right Column: Games -->
            <div class="col-lg-4">
                <div class="games-section p-4 rounded-3 shadow-sm">
                    <h3 class="fw-bold mb-4 text-white d-flex align-items-center">
                        <i class="bi bi-controller me-2 fs-3"></i> 
                        Games
                        <span class="badge bg-danger ms-2 badge-new">New</span>
                    </h3>
                    
                    @if($games->count())
                        <div class="row g-3">
                            @foreach($games as $game)
                                <div class="col-12">
                                    <div class="card game-card shadow-sm h-100 border-0">
                                        <div class="card-body d-flex flex-column text-center">
                                            <div class="mb-2">
                                                <i class="bi bi-controller display-4 text-success"></i>
                                            </div>
                                            <h5 class="fw-bold">{{ $game->title }}</h5>
                                            <p class="text-muted">{{ Str::limit($game->description, 80) }}</p>
                                            <a href="{{ $game->game_url }}" 
                                            class="btn btn-success w-100 mt-auto" target="_blank">
                                                <i class="bi bi-play-fill me-1"></i> Play Game
                                            </a>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <p class="text-white-50 fst-italic">No games available for your grade yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

@endsection
