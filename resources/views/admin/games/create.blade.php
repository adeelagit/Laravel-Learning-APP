@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Add Game</h2>

    <form action="{{ route('admin.games.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="title" class="form-label">Game Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="description" class="form-label">Description (optional)</label>
            <textarea name="description" id="description" class="form-control" rows="3">{{ old('description') }}</textarea>
            @error('description') <small class="text-danger">{{ $message }}</small> @enderror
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
            <label for="game_url" class="form-label">Game URL (e.g., https://example.com/game)</label>
            <input type="url" name="game_url" id="game_url" class="form-control" value="{{ old('game_url') }}" required>
            @error('game_url') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <button type="submit" class="btn btn-success">Save Game</button>
    </form>
</div>

<script>
    // Optional AJAX for topic loading by grade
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
