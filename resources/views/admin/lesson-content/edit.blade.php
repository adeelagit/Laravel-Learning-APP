@extends('admin.dashboard')

@section('content')
<div class="container mt-5">
    <h2>Edit Lesson Content</h2>

    <form action="{{ route('admin.lesson-content.update', $content->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="title" class="form-label">Content Title</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $content->title) }}" required>
            @error('title') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="grade_id" class="form-label">Grade</label>
            <select name="grade_id" id="grade_id" class="form-control" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ old('grade_id',$content->grade_id) == $grade->id ? 'selected' : '' }}>{{ $grade->name }}</option>
                @endforeach
            </select>
            @error('grade_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="topic_id" class="form-label">Topic</label>
            <select name="topic_id" id="topic_id" class="form-control" required>
                <option value="">Select Topic</option>
                @foreach($topics as $topic)
                    <option value="{{ $topic->id }}" {{ old('topic_id',$content->topic_id) == $topic->id ? 'selected' : '' }}>{{ $topic->title }}</option>
                @endforeach
            </select>
            @error('topic_id') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="type" class="form-label">Content Type</label>
            <select name="type" id="type" class="form-control" required>
                <option value="">Select type</option>
                <option value="video" {{ old('type', $content->type) == 'video' ? 'selected' : '' }}>Video</option>
                <option value="animation" {{ old('type', $content->type) == 'animation' ? 'selected' : '' }}>Animation</option>
                <option value="pdf" {{ old('type', $content->type) == 'pdf' ? 'selected' : '' }}>PDF</option>
            </select>
            @error('type') <small class="text-danger">{{ $message }}</small> @enderror
        </div>

        <div class="mb-3">
            <label for="file" class="form-label">Replace File (optional)</label>
            <input type="file" name="file" id="file" class="form-control">
            @error('file') <small class="text-danger">{{ $message }}</small> @enderror

            <small class="form-text text-muted">
                Current File: <a href="{{ asset('storage/' . $content->file_path) }}" target="_blank">View</a>
            </small>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.lesson-content.index') }}" class="btn btn-secondary">Cancel</a>
    </form>
</div>
@endsection
