@extends('admin.dashboard')

@section('title', 'Edit Grade')

@section('content')
<div class="bg-white p-3 rounded shadow">
  <h2>Edit Grade</h2>

  @if ($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <form method="POST" action="{{ route('admin.grades.update', $grade) }}">
    @csrf
    @method('PUT')

    <div class="mb-3">
      <label for="level" class="form-label">Grade Level</label>
      <input type="number" min="1" max="12" name="level" id="level" class="form-control" value="{{ old('level', $grade->level) }}" required>
    </div>

    <div class="mb-3">
      <label for="name" class="form-label">Grade Name</label>
      <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $grade->name) }}" required>
    </div>

    <button class="btn btn-primary">Update Grade</button>
    <a href="{{ route('admin.grades.index') }}" class="btn btn-secondary ms-2">Cancel</a>
  </form>
</div>
@endsection
