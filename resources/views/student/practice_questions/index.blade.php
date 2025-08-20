@extends('layouts.student')

@section('content')
<div class="container mt-4">
    <h2 class="mb-4">📝 Practice Questions</h2>

    @php
        // Get user's attempts safely
        $attempts = Auth::user()->practiceAttempts ?? collect();

        // Prepare attempts indexed by question_id for easy access
        $attempts = $attempts->keyBy('practice_question_id');

        // Progress calculation
        $total = $questions->count();
        $completed = $attempts->count();
        $progress = $total ? round(($completed / $total) * 100) : 0;
    @endphp

    <!-- Progress Bar -->
    <div class="mb-3">
        <div class="progress">
            <div class="progress-bar bg-success" role="progressbar"
                 style="width: {{ $progress }}%;" aria-valuenow="{{ $progress }}"
                 aria-valuemin="0" aria-valuemax="100">
                 {{ $progress }}%
            </div>
        </div>
        <small>{{ $completed }} / {{ $total }} completed</small>
    </div>

    @if($total > 0)
        <form action="{{ route('student.practice-questions.submit') }}" method="POST">
            @csrf

            @foreach($questions as $index => $question)
                @php
                    // Get attempt for this specific question
                    $attempt = $attempts->get($question->id);

                    // Decode submitted options safely
                    $submitted = $attempt ? json_decode($attempt->submitted_options, true) ?? [] : [];

                    // Check if question is already attempted
                    $disabled = $attempt ? 'disabled' : '';
                @endphp

                <div class="card mb-3 shadow-sm">
                    <div class="card-body">
                        <h5>Q{{ $index + 1 }}: {{ $question->question_text }}</h5>

                        @foreach($question->options as $option)
                            @php
                                // Preserve old answers on validation error
                                $oldAnswer = old('question_' . $question->id, []);
                                if (!is_array($oldAnswer)) $oldAnswer = [$oldAnswer];
                                $checked = in_array($option->id, $oldAnswer) ? 'checked' : '';
                            @endphp

                            <div class="form-check mb-1">
                                @if($question->question_type === 'radio')
                                    <input class="form-check-input border-dark"
                                           type="radio"
                                           name="question_{{ $question->id }}"
                                           id="option_{{ $option->id }}"
                                           value="{{ $option->id }}"
                                           {{ $checked }} {{ $disabled }}>
                                @else
                                    <input class="form-check-input border-dark"
                                           type="checkbox"
                                           name="question_{{ $question->id }}[]"
                                           id="option_{{ $option->id }}"
                                           value="{{ $option->id }}"
                                           {{ $checked }} {{ $disabled }}>
                                @endif

                                <label class="form-check-label" for="option_{{ $option->id }}">
                                    {{ $option->option_text }}

                                    {{-- Show ✅ or ❌ only after attempt --}}
                                    @if($attempt)
                                        @if($option->is_correct)
                                            <span class="text-success">✅</span>
                                        @elseif(in_array($option->id, $submitted))
                                            <span class="text-danger">❌</span>
                                        @endif
                                    @endif
                                </label>
                            </div>
                        @endforeach

                        {{-- Show final result after submission --}}
                        @if($attempt)
                            <small class="{{ $attempt->is_correct ? 'text-success' : 'text-danger' }}">
                                <b><i>This question is {{ $attempt->is_correct ? 'correct' : 'incorrect' }}.</i></b>
                            </small>
                        @endif
                    </div>
                </div>
            @endforeach

            {{-- Submit Button --}}
            <button type="submit" class="btn btn-success" {{ $completed === $total ? 'disabled' : '' }}>
                Submit Answers
            </button>
        </form>
    @else
        <p class="text-muted">No practice questions available for your grade yet.</p>
    @endif
</div>
@endsection
