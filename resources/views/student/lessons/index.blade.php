@extends('layouts.student')

@section('content')
<div class="container mt-5">
    <h2 class="mb-4">My Lessons</h2>

    {{-- Topic Filter --}}
    <div class="mb-3">
        <label for="topicFilter" class="form-label fw-bold">Filter by Topic:</label>
        <select id="topicFilter" class="form-select">
            <option value="">All Topics</option>
            @foreach($topics as $topic)
                <option value="{{ $topic->id }}" {{ request('topic_id') == $topic->id ? 'selected' : '' }}>
                    {{ $topic->title }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="row mt-3 p-3 bg-white rounded shadow" id="lessonContainer">
        @forelse($lessons as $lesson)
            <div class="col-md-4 mb-3">
                <div class="card shadow">
                    <div class="card-header bg-body-secondary">
                        <h5>{{ $lesson->title }}</h5>
                    </div>
                    <div class="card-body">
                        @if(!empty($lesson->skillType->name))
                            <p>Skill Type: {{ $lesson->skillType->name}}</p>
                        @endif
                        <p class="mt-1"><small>Topic: {{ $lesson->topic->title }}</small></p>
                        <a href="{{ asset('storage/'.$lesson->file_path) }}" target="_blank" class="btn btn-primary btn-sm">View Lesson</a>
                    </div>
                </div>
            </div>
        @empty
            <p>No lessons available for your grade.</p>
        @endforelse
    </div>
</div>

<script>
    document.getElementById('topicFilter').addEventListener('change', function(){
        let topicId = this.value;
        let url = topicId ? `?topic_id=${topicId}` : '';
        window.location.href = '{{ route("student.lessons.index") }}' + url;
    });
</script>
@endsection
