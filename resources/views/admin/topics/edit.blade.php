@extends('admin.dashboard')

@section('content')
<div class="bg-white p-3 rounded shadow">
    <h2>Edit Topic</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.topics.update', $topic) }}">
        @csrf
        @method('PUT')

        <div class="form-group p-1">
            <label>Topic Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title', $topic->title) }}" required>
        </div>

        <div class="form-group p-1">
            <label>Grade</label>
            <select name="grade_id" class="form-control" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ old('grade_id', $topic->grade_id) == $grade->id ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group p-1">
            <label>Description (optional)</label>
            <textarea name="description" class="form-control">{{ old('description', $topic->description) }}</textarea>
        </div>

        <button class="btn btn-primary mt-2">Update Topic</button>
    </form>
</div>
@endsection
