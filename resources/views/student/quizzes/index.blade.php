@extends('layouts.student')

@section('content')
<div class="container mt-4">
    <h2>📊 Quizzes</h2>

    @if($quizzes->count())
        <div class="row mt-4">
            @foreach($quizzes as $quiz)
                <div class="col-md-6">
                    <div class="card mb-3 shadow-sm">
                        <div class="card-body">
                            <h5 class="card-title">{{ $quiz->title }}</h5>
                            <p class="card-text">{{ $quiz->description ?? 'No description available' }}</p>
                            <p class="text-muted">Topic: {{ $quiz->topic->title ?? '-' }}</p>
                            <a href="{{ route('student.quiz.show', $quiz->id) }}" class="btn btn-primary">Attempt Quiz</a>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    @else
        <p>No quizzes available for your grade yet.</p>
    @endif
</div>
@endsection
