@extends('admin.dashboard')

@section('content')
<div class="bg-white p-3 rounded shadow">
    <h2 class="pb-3">Manage Topics</h2>

    <div class="d-flex justify-content-between">
        <form method="GET" action="{{ route('admin.topics.index') }}">    
            <label>Filter by Grade:</label>
            <select name="grade_id" onchange="this.form.submit()">
                <option value="">All Grades</option>
                @foreach($grades as $grade)
                    <option value="{{ $grade->id }}" {{ (isset($gradeId) && $gradeId == $grade->id) ? 'selected' : '' }}>
                        {{ $grade->name }}
                    </option>
                @endforeach
            </select>
        </form>

        <a href="{{ route('admin.topics.create') }}" class="btn btn-primary">Add New Topic</a>
    </div>

    <div>
        <table class="table mt-3 table-striped p-2">
            <thead>
                <tr class="table-info">
                    <th>Title</th>
                    <th>Grade</th>
                    <th>Description</th>
                    <th style="width:160px;">Actions</th>
                </tr>
            </thead>
            <tbody>
                @forelse($topics as $topic)
                    <tr>
                        <td>{{ $topic->title }}</td>
                        <td>{{ $topic->grade->name }}</td>
                        <td>{{ Str::limit($topic->description, 50) }}</td>
                        <td>
                            <a href="{{ route('admin.topics.edit', $topic) }}" class="btn btn-sm btn-warning">Edit</a>

                            <form action="{{ route('admin.topics.destroy', $topic) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this topic?');">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-sm btn-danger" type="submit">Delete</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4">No topics found.</td></tr>
                @endforelse
            </tbody>
        </table>

        {{ $topics->withQueryString()->links() }}

    </div>
</div>

@endsection
