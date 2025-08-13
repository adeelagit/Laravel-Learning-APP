@extends('layouts.student')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">📝 Practice Questions</h2>

    @php
        $attempts = Auth::user()->practiceAttempts ?? collect();
        $attempts = $attempts->pluck('is_correct','practice_question_id');
        $total = $questions->count();
        $completed = $attempts->count();
        $progress = $total ? round($completed/$total*100) : 0;
    @endphp

    <!-- Progress Bar -->
    <div class="mb-3">
        <div class="progress">
            <div class="progress-bar" role="progressbar" style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}" aria-valuemin="0" aria-valuemax="100">{{ $progress }}%</div>
        </div>
        <small>{{ $completed }} / {{ $total }} completed</small>
    </div>

    @if($questions->count())
        <form action="{{ route('student.practice-questions.submit') }}" method="POST">
            @csrf
            @foreach($questions as $index => $question)
                @php
                    $attempt = $attempts->get($question->id); // returns PracticeQuestionAttempt or null                
                @endphp
                
                <div class="card mb-3">
                    <div class="card-body">
                        <h5>Q{{ $index + 1 }}: {{ $question->question_text }}</h5>

                        @foreach($question->options as $option)
                            @php
                                $oldAnswer = old('question_'.$question->id, []);
                                if(!is_array($oldAnswer)) $oldAnswer = [$oldAnswer]; // ensure array
                                $checked = in_array($option->id, $oldAnswer) ? 'checked' : '';
                            @endphp
                            <div class="form-check">
                                @if($question->question_type == 'radio')
                                    <input class="form-check-input" type="radio" name="question_{{ $question->id }}" id="option_{{ $option->id }}" value="{{ $option->id }}" {{ $checked }} {{ $attempt !== null ? 'disabled' : '' }}>
                                @else
                                    <input class="form-check-input" type="checkbox" name="question_{{ $question->id }}[]" id="option_{{ $option->id }}" value="{{ $option->id }}" {{ $checked }} {{ $attempt !== null ? 'disabled' : '' }}>
                                @endif
                                <label class="form-check-label" for="option_{{ $option->id }}">
                                    {{ $option->option_text }}
                                    @if($attempt)
                @php $submitted = $attempt->submitted_options ?? []; @endphp
                @if($option->is_correct)
                    <span class="text-success">✔</span>
                @elseif(in_array($option->id, $submitted))
                    <span class="text-danger">✖</span>
                @endif
            @endif
                                </label>
                            </div>
                        @endforeach

                        @if($attempt !== null)
                            <small class="text-muted">This question is {{ $attempt ? 'correct' : 'incorrect' }}.</small>
                        @endif
                    </div>
                </div>
            @endforeach

            <button type="submit" class="btn btn-success">Submit Answers</button>
        </form>
    @else
        <p>No practice questions available for your grade yet.</p>
    @endif
</div>
@endsection
