@extends('layouts.student')

@section('content')
<div class="container mt-4">
    <h2>📝 {{ $quiz->title }}</h2>
    <p>{{ $quiz->description ?? 'No description provided.' }}</p>

    <form method="POST" action="{{ route('student.quiz.submit', $quiz->id) }}">
        @csrf
        @foreach($quiz->questions as $question)
            <div class="card mb-3">
                <div class="card-body">
                    <strong>{{ $loop->iteration }}. {{ $question->question_text }}</strong>
                    <div class="mt-2">
                        @foreach($question->options as $option)
                            <div class="form-check">
                                @if($question->question_type == 'radio')
                                    <input class="form-check-input" type="radio" name="question_{{ $question->id }}" value="{{ $option->id }}" id="option_{{ $option->id }}">
                                @else
                                    <input class="form-check-input" type="checkbox" name="question_{{ $question->id }}[]" value="{{ $option->id }}" id="option_{{ $option->id }}">
                                @endif
                                <label class="form-check-label" for="option_{{ $option->id }}">
                                    {{ $option->option_text }}
                                </label>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        @endforeach

        <button type="submit" class="btn btn-success">Submit Quiz</button>
    </form>
</div>
@endsection
