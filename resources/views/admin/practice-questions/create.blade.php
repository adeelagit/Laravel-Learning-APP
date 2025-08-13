@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Add Practice Question</h2>

    <form action="{{ route('admin.practice-questions.store') }}" method="POST">
        @csrf

        {{-- Grade --}}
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

        {{-- Topic --}}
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

        {{-- Question --}}
        <div class="mb-3">
            <label for="question_text" class="form-label">Question Text</label>
            <textarea name="question_text" id="question_text" class="form-control" rows="3" required>{{ old('question_text') }}</textarea>
            @error('question_text') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Question Type --}}
        <div class="mb-3">
            <label class="form-label">Question Type</label>
            <select name="question_type" id="question_type" class="form-control" required>
                <option value="radio">Single Choice</option>
                <option value="checkbox">Multiple Choice</option>
            </select>
            @error('question_type') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        {{-- Options --}}
        <div class="mb-3">
            <label class="form-label">Options</label>
            <div id="optionsWrapper">
                <div class="d-flex gap-2 mb-2 option-item">
                    <input type="text" name="options[0][text]" placeholder="Option text" class="form-control" required>
                    <input type="radio" name="correct_answer[]" value="0" class="correct-radio">
                    <input type="checkbox" name="correct_answer[]" value="0" class="correct-checkbox d-none">
                    <button type="button" class="btn btn-danger btn-sm remove-option">X</button>
                </div>
            </div>
            <button type="button" class="btn btn-secondary btn-sm" id="addOption">+ Add Option</button>
        </div>

        <button type="submit" class="btn btn-success m-3">Save Question</button>
    </form>
</div>

<script>
    let optionIndex = 1;

    function toggleOptionType() {
        let type = document.getElementById('question_type').value;
        document.querySelectorAll('.correct-radio').forEach(r => r.classList.toggle('d-none', type !== 'radio'));
        document.querySelectorAll('.correct-checkbox').forEach(c => c.classList.toggle('d-none', type !== 'checkbox'));
    }

    // Add option dynamically
    document.getElementById('addOption').addEventListener('click', function () {
        let type = document.getElementById('question_type').value;
        let wrapper = document.getElementById('optionsWrapper');
        let div = document.createElement('div');
        div.classList.add('d-flex', 'gap-2', 'mb-2', 'option-item');

        div.innerHTML = `
            <input type="text" name="options[${optionIndex}][text]" placeholder="Option text" class="form-control" required>
            <input type="radio" name="correct_answer[]" value="${optionIndex}" class="correct-radio ${type !== 'radio' ? 'd-none' : ''}">
            <input type="checkbox" name="correct_answer[]" value="${optionIndex}" class="correct-checkbox ${type !== 'checkbox' ? 'd-none' : ''}">
            <button type="button" class="btn btn-danger btn-sm remove-option">X</button>
        `;
        wrapper.appendChild(div);
        optionIndex++;
    });

    // Remove option
    document.addEventListener('click', function (e) {
        if (e.target.classList.contains('remove-option')) {
            e.target.parentElement.remove();
        }
    });

    // Toggle radio/checkbox when type changes
    document.getElementById('question_type').addEventListener('change', toggleOptionType);

    // Load topics when grade changes
    document.getElementById('grade_id').addEventListener('change', function () {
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

    // Run once on page load to set initial design
    toggleOptionType();

</script>


@endsection
