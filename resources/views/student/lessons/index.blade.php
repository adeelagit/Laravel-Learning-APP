@extends('layouts.student')

@section('content')
    <div class="container mt-5">
        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mb-4 flex-wrap">
        <h2 class="mb-3 mb-md-0">{{ 'My Lessons' }}</h2>

        <!-- Right: Inline Filter -->
        <div class="d-flex align-items-center position-relative">
            <label for="topicFilter" class="form-label fw-bold me-2 mb-0">Filter by Topic:</label>
            <div class="position-relative">
                <i class="bi bi-search position-absolute" 
                style="top: 50%; left: 10px; transform: translateY(-50%); color: #6c757d;"></i>
                <select id="topicFilter" class="form-select ps-5 filter-hover">
                    <option value="">All Topics</option>
                    @foreach($topics as $topic)
                        <option value="{{ $topic->id }}" {{ request('topic_id') == $topic->id ? 'selected' : '' }}>
                            {{ $topic->title }}
                        </option>
                    @endforeach
                </select>
            </div>
        </div>
    </div>

    <div class="row mt-3 p-3" id="lessonContainer" style="background-color:#d0d3d7">
        @forelse($lessons as $lesson)
            <div class="col-md-4 mb-3">
                <div class="card lesson-card h-100 border-0 shadow-md text-center p-3">
                    <!-- Static Icon -->
                    <div class="lesson-icon mb-3">
                        <i class="bi bi-journal-text display-1 text-primary"></i>
                    </div>

                    <!-- Content -->
                    <div class="card-body">
                        <h5 class="card-title fw-bold">{{ $lesson->title }}</h5>
                        @if(!empty($lesson->skillType->name))
                            <p>Skill Type: {{ $lesson->skillType->name}}</p>
                        @endif
                        <a href="{{ asset('storage/'.$lesson->file_path) }}"  target="_blank" class="btn btn-primary w-100">
                            <i class="bi bi-play-fill me-1"></i> View Lesson
                        </a>
                    </div>

                    <!-- Footer -->
                    <div class="card-footer text-muted small text-end">
                        {{ $lesson->created_at->diffForHumans() }}
                    </div>
                </div>
            </div>
        @empty
            <p class="">No lessons available for your grade.</p>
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
