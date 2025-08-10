@extends('admin.dashboard')

@section('content')
<div>
    <form method="GET" action="{{ route('admin.lesson-content.index') }}" class="mb-4">
    <div class="row g-2">

        <div class="col-md-3">
            <select name="grade_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Select Grade --</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ request('grade_id') == $grade->id ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="skill_type_id" class="form-select" onchange="this.form.submit()">
                <option value="">-- Select Skill Type --</option>
                @foreach($skillTypes as $skill)
                    <option value="{{ $skill->id }}" {{ request('skill_type_id') == $skill->id ? 'selected' : '' }}>
                        {{ $skill->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="col-md-3">
            <select name="difficulty_level" class="form-select" onchange="this.form.submit()">
                <option value="">-- Select Difficulty --</option>
                @foreach(['Easy', 'Medium', 'Hard'] as $level)
                    <option value="{{ $level }}" {{ request('difficulty_level') == $level ? 'selected' : '' }}>
                        {{ $level }}
                    </option>
                @endforeach
            </select>
        </div>

    </div>
</form>

</div>

<div class="bg-white p-3 rounded shadow-sm">
    <div class="d-flex justify-content-between align-items-center mb-3">
        <h2 class="mb-0">Lesson Content List</h2>
        <a href="{{ route('admin.lesson-content.create') }}" class="btn btn-success">
            + Upload New Content
        </a>
    </div>

    @if($contents->count())

        {{-- Group content by type --}}
        @php
            $groupedContents = $contents->groupBy('type');
        @endphp

        @foreach($groupedContents as $type => $items)
            <h5 class="mt-5 mb-3">
                @if($type === 'pdf')
                    📄 PDF Files
                @elseif($type === 'video')
                    🎥 Videos
                @elseif($type === 'animation')
                    🎬 Animations
                @else
                    📦 Other Files
                @endif
            </h5>

            <div class="row g-4">
                @foreach($items as $content)
                    <div class="col-lg-4 col-md-6 col-sm-12">
                        <div class="card shadow lesson-card border-0">
                            <div class="card-body">
                                <h5 class="card-title fw-bold text-primary mb-3">{{ $content->title }}</h5>

                                <ul class="list-unstyled mb-3">
                                    <li><strong>Grade:</strong> {{ $content->grade->name }}</li>
                                    <li><strong>Topic:</strong> {{ $content->topic->title }}</li>
                                    <li><strong>Type:</strong> {{ ucfirst($content->type) }}</li>
                                </ul>

                                <div class="mb-3">
                                    @if($content->type == 'pdf')
                                        <a href="{{ asset('storage/' . $content->file_path) }}" target="_blank" class="btn btn-outline-primary btn-sm w-100">
                                            📄 View PDF
                                        </a>
                                    @elseif(in_array($content->type, ['video', 'animation']))
                                        <div class="video-preview">
                                            <video controls>
                                                <source src="{{ asset('storage/' . $content->file_path) }}" type="video/mp4">
                                                Your browser does not support the video tag.
                                            </video>
                                        </div>
                                    @else
                                        <a href="{{ asset('storage/' . $content->file_path) }}" target="_blank" class="btn btn-outline-secondary btn-sm w-100">
                                            ⬇ Download
                                        </a>
                                    @endif
                                </div>

                                <small class="text-muted">Uploaded: {{ $content->created_at->format('d M, Y') }}</small>
                            </div>

                            <div class="card-footer bg-light border-0 d-flex justify-content-between">
                                <a href="{{ route('admin.lesson-content.edit', $content->id) }}" class="btn btn-warning btn-sm">
                                    ✏ Edit
                                </a>
                                <form action="{{ route('admin.lesson-content.destroy', $content->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this content?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-danger btn-sm">🗑 Delete</button>
                                </form>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        @endforeach

        <div class="mt-4">
            {{ $contents->links() }}
        </div>
    @else
        <p class="text-muted">No lesson content uploaded yet.</p>
    @endif
</div>
@endsection
