@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Add Quiz</h2>

    <form action="{{ route('admin.quizzes.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Quiz Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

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
        <label for="questions" class="form-label">Select Questions</label>

        <div class="dropdown">
            <button class="btn btn-outline-secondary dropdown-toggle w-100 text-start" type="button" id="dropdownQuestions" data-bs-toggle="dropdown" aria-expanded="false">
                Select Questions
            </button>
            <ul class="dropdown-menu w-100 p-2" aria-labelledby="dropdownQuestions" style="max-height: 250px; overflow-y: auto;">
                @foreach($questions as $question)
                    <li class="form-check">
                        <input class="form-check-input" type="checkbox" value="{{ $question->id }}" id="question{{ $question->id }}" name="questions[]" 
                            @if(in_array($question->id, old('questions', $selectedQuestions ?? []))) checked @endif>
                        <label class="form-check-label" for="question{{ $question->id }}">
                            {{ $question->question_text }}
                        </label>
                    </li>
                @endforeach
            </ul>
            </div>

            @error('questions') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Save Quiz</button>
    </form>
</div>

<script>
    // update topics dropdown on grade change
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

    document.addEventListener('DOMContentLoaded', function () {
        const dropdown = document.getElementById('dropdownQuestions');
        const checkboxes = document.querySelectorAll('input[name="questions[]"]');

        function updateButtonText() {
            const selected = Array.from(checkboxes).filter(c => c.checked).length;
            dropdown.textContent = selected ? `${selected} question(s) selected` : 'Select Questions';
        }

        checkboxes.forEach(cb => cb.addEventListener('change', updateButtonText));
        updateButtonText(); // initialize
    });
</script>
@endsection
