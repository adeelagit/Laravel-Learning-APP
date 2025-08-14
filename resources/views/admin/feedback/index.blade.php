@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>💬 Student Feedback</h2>

    <form method="GET" class="mb-3">
        <label>Filter by Type:</label>
        <select name="type" class="form-select w-auto d-inline-block" onchange="this.form.submit()">
            <option value="">All</option>
            <option value="lesson" {{ request('type')=='lesson' ? 'selected' : '' }}>Lesson</option>
            <option value="quiz" {{ request('type')=='quiz' ? 'selected' : '' }}>Quiz</option>
            <option value="game" {{ request('type')=='game' ? 'selected' : '' }}>Game</option>
        </select>
    </form>

    @if($feedbacks->count())
        <table class="table table-striped table-bordered">
            <thead>
                <tr>
                    <th>Student</th>
                    <th>Type</th>
                    <th>Message</th>
                    <th>Submitted At</th>
                    <th>Status</th>
                    <th>Admin Reply</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
                @foreach($feedbacks as $f)
                    <tr>
                        <td>{{ $f->student->name ?? 'N/A' }}</td>
                        <td>{{ ucfirst($f->type) }}</td>
                        <td>{{ $f->message }}</td>
                        <td>{{ $f->created_at->format('d M Y H:i') }}</td>
                        <td>
                            @if($f->status == 'addressed')
                                <span class="badge bg-success">Addressed</span>
                            @else
                                <span class="badge bg-warning text-dark">Pending</span>
                            @endif
                        </td>
                        <td>
                            @if($f->status == 'addressed')
                                <button class="btn btn-sm btn-info" disabled>Replied</button>
                            @else
                                <a href="{{ route('admin.feedbacks.reply', $f->id) }}" class="btn btn-sm btn-primary">Reply</a>
                            @endif
                        </td>

                        <td>
                            <form action="{{ route('admin.feedbacks.destroy', $f->id) }}" method="POST" onsubmit="return confirm('Are you sure to delete this feedback?');">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{ $feedbacks->links() }}
    @else
        <p>No feedback available.</p>
    @endif
</div>
@endsection
