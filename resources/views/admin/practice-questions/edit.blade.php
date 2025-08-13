@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Edit Practice Question</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('admin.practice-questions.update', $question->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Grade --}}
        <div class="mb-3">
            <label class="form-label">Grade</label>
            <select name="grade_id" class="form-select" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ $grade->id == $question->grade_id ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Topic --}}
        <div class="mb-3">
            <label class="form-label">Topic</label>
            <select name="topic_id" class="form-select" required>
                <option value="">Select Topic</option>
                @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ $topic->id == $question->topic_id ? 'selected' : '' }}>
                        {{ $topic->title }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Question Text --}}
        <div class="mb-3">
            <label class="form-label">Question</label>
            <textarea name="question_text" class="form-control" rows="3" required>{{ old('question_text', $question->question_text) }}</textarea>
        </div>

        {{-- Question Type --}}
        <div class="mb-3">
            <label class="form-label">Question Type</label>
            <select name="question_type" class="form-select" required id="questionType">
                <option value="radio" {{ $question->question_type == 'radio' ? 'selected' : '' }}>Single Choice</option>
                <option value="checkbox" {{ $question->question_type == 'checkbox' ? 'selected' : '' }}>Multiple Choice</option>
            </select>
        </div>

        {{-- Options --}}
        <div class="mb-3">
            <label class="form-label">Options</label>
            <div id="optionsContainer">
                @foreach($question->options as $i => $opt)
                    <div class="input-group mb-2">
                        @if($question->question_type === 'radio')
                            <div class="input-group-text">
                                <input type="radio" name="correct_option" value="{{ $i }}" {{ $opt->is_correct ? 'checked' : '' }}>
                            </div>
                        @else
                            <div class="input-group-text">
                                <input type="checkbox" name="correct_options[]" value="{{ $i }}" {{ $opt->is_correct ? 'checked' : '' }}>
                            </div>
                        @endif
                        <input type="text" name="options[]" class="form-control" value="{{ $opt->option_text }}" required>
                    </div>
                @endforeach
            </div>
        </div>

        {{-- Submit --}}
        <button type="submit" class="btn btn-success">Update Question</button>
        <a href="{{ route('admin.practice-questions.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>

{{-- Script to toggle input type when question type changes --}}
<script>
document.getElementById('questionType').addEventListener('change', function () {
    let type = this.value;
    document.querySelectorAll('#optionsContainer .input-group-text input').forEach(input => {
        input.type = (type === 'radio') ? 'radio' : 'checkbox';
        input.name = (type === 'radio') ? 'correct_option' : 'correct_options[]';
    });
});
</script>
@endsection
