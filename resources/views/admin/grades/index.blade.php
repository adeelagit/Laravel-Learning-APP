@extends('admin.dashboard')

@section('title', 'Grades')

@section('content')
<h2>Grades</h2>

<a href="{{ route('admin.grades.create') }}" class="btn btn-primary mb-3">Add New Grade</a>

<table class="table table-bordered table-striped">
  <thead>
    <tr>
      <th>Level</th>
      <th>Name</th>
      <th style="width:160px;">Actions</th>
    </tr>
  </thead>
  <tbody>
    @forelse($grades as $grade)
      <tr>
        <td>{{ $grade->level }}</td>
        <td>{{ $grade->name }}</td>
        <td>
          <a href="{{ route('admin.grades.edit', $grade) }}" class="btn btn-sm btn-warning">Edit</a>
          <form action="{{ route('admin.grades.destroy', $grade) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this grade?');">
            @csrf
            @method('DELETE')
            <button class="btn btn-sm btn-danger" type="submit">Delete</button>
          </form>
        </td>
      </tr>
    @empty
      <tr><td colspan="3" class="text-center">No grades found.</td></tr>
    @endforelse
  </tbody>
</table>

{{ $grades->links() }}

@endsection
