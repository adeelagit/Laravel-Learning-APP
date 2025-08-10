@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Upload Lesson Content</h2>

    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    <div class="bg-white p-3 rounded shadow">
        <form action="{{ route('admin.lesson-content.store') }}" method="POST" enctype="multipart/form-data">
            @csrf
            <div class="mb-3 mt-3">
                <label for="title" class="form-label">Content Title</label>
                <input type="text" name="title" id="title" class="form-control" required>
                @error('title') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="grade_id" class="form-label">Grade</label>
                <select name="grade_id" id="grade_id" class="form-control" required>
                    <option value="">Select Grade</option>
                    @foreach($grades as $grade)
                        <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                    @endforeach
                </select>
                @error('grade_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="skill_type_id" class="form-label">Skill Type</label>

                <select name="skill_type_id" class="form-select" required>
                    @foreach($skillTypes as $skill)
                        <option value="{{ $skill->id }}" {{ old('skill_type_id', $content->skill_type_id ?? '') == $skill->id ? 'selected' : '' }}>
                            {{ $skill->name }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="difficulty_level" class="form-label">Level</label>
                <select name="difficulty_level" class="form-select" required>
                    @foreach(['Easy', 'Medium', 'Hard'] as $level)
                        <option value="{{ $level }}" {{ old('difficulty_level', $content->difficulty_level ?? '') == $level ? 'selected' : '' }}>
                            {{ $level }}
                        </option>
                    @endforeach
                </select>
            </div>
            <div class="mb-3">
                <label for="topic_id" class="form-label">Topic</label>
                <select name="topic_id" id="topic_id" class="form-control" required>
                    <option value="">Select Topic</option>
                    {{-- fill data from java script --}}
                </select>
                @error('topic_id') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="type" class="form-label">Content Type</label>
                <select name="type" id="type" class="form-control" required>
                    <option value="">Select type</option>
                    <option value="video">Video</option>
                    <option value="animation">Animation</option>
                    <option value="pdf">PDF</option>
                </select>
                @error('type') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <div class="mb-3">
                <label for="file" class="form-label">Upload File</label>
                <input type="file" name="file" id="file" class="form-control" required>
                @error('file') <small class="text-danger">{{ $message }}</small> @enderror
            </div>

            <button type="submit" class="btn btn-primary">Upload</button>
        </form>
    </div>
</div>
@endsection

@section('customJs')
    <script>
        // select topic based on grade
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