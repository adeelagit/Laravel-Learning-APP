@extends('admin.dashboard')

@section('title', 'Create Grade')

@section('content')
<div class="bg-white p-3 rounded shadow">
  <h2>Create Grade</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.grades.store') }}">
    @csrf

    <div class="mb-3">
      <label for="level" class="form-label">Grade Level (e.g., 1)</label>
      <input type="number" min="1" max="12" name="level" id="level" class="form-control" value="{{ old('level') }}" required>
    </div>

    <div class="mb-3">
      <label for="name" class="form-label">Grade Name (e.g., Grade 1)</label>
      <input type="text" name="name" id="name" class="form-control" value="{{ old('name') }}" required>
    </div>

    <button class="btn btn-success">Create Grade</button>
    <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
@endsection
