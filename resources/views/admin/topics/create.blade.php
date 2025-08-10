@extends('admin.dashboard')

@section('content')
<div class="bg-white p-3 rounded shadow">
    <h2 class="mb-3">Create New Topic</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>@foreach ($errors->all() as $error) <li>{{ $error }}</li> @endforeach</ul>
        </div>
    @endif

    <form method="POST" action="{{ route('admin.topics.store') }}">
        @csrf
        <div class="form-group">
            <label>Topic Title</label>
            <input type="text" name="title" class="form-control" value="{{ old('title') }}" required>
        </div>

        <div class="form-group pt-2">
            <label>Grade</label>
            <select name="grade_id" class="form-control" required>
                <option value="">Select Grade</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ old('grade_id') == $grade->id ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="form-group pt-2">
            <label>Description (optional)</label>
            <textarea name="description" class="form-control">{{ old('description') }}</textarea>
        </div>

        <button class="btn btn-success mt-2">Create Topic</button>
    </form>
</div>
@endsection
