@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Add Practice Question</h2>

    <form action="{{ route('admin.practice-questions.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="grade_id" class="form-label">Grade</label>
            <select name="grade_id" id="grade_id" class="form-control" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
            @error('grade_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="topic_id" class="form-label">Topic</label>
            <select name="topic_id" id="topic_id" class="form-control" required>
                <option value="">Select Topic</option>
                @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ old('topic_id') == $topic->id ? 'selected' : '' }}>
                        {{ $topic->title }}
                    </option>
                @endforeach
            </select>
            @error('topic_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="question_text" class="form-label">Question Text</label>
            <textarea name="question_text" id="question_text" class="form-control" rows="3" required>{{ old('question_text') }}</textarea>
            @error('question_text') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="options" class="form-label">Options (JSON Array)</label>
            <textarea name="options" id="options" class="form-control" rows="3" placeholder='e.g. ["Option A", "Option B", "Option C"]' required>{{ old('options') }}</textarea>
            @error('options') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="correct_answer" class="form-label">Correct Answer</label>
            <input type="text" name="correct_answer" id="correct_answer" class="form-control" value="{{ old('correct_answer') }}" required>
            @error('correct_answer') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Save Question</button>
    </form>
</div>

<script>
    // Optional: AJAX for dynamic topics based on selected grade
    document.getElementById('grade_id').addEventListener('change', function() {
        let gradeId = this.value;
        fetch(`/admin/topics-by-grade/${gradeId}`)
            .then(response => response.json())
            .then(data => {
                let topicSelect = document.getElementById('topic_id');
                topicSelect.innerHTML = '<option value="">Select Topic</option>';
                data.forEach(topic => {
                    let option = document.createElement('option');
                    option.value = topic.id;
                    option.text = topic.title;
                    topicSelect.appendChild(option);
                });
            });
    });
</script>
@endsection
