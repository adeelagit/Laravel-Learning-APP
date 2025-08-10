@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Quizzes</h2>

    <a href="{{ route('admin.quizzes.create') }}" class="btn btn-primary mb-3">Add New Quiz</a>

    @if($quizzes->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Grade</th>
                    <th>Topic</th>
                    <th>Number of Questions</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($quizzes as $quiz)
                <tr>
                    <td>{{ $quiz->title }}</td>
                    <td>{{ $quiz->grade->name }}</td>
                    <td>{{ $quiz->topic->title }}</td>
                    <td>{{ $quiz->questions->count() }}</td>
                    <td>
                        <a href="{{ route('admin.quizzes.edit', $quiz->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.quizzes.destroy', $quiz->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this quiz?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $quizzes->links() }}

    @else
        <p>No quizzes found.</p>
    @endif
</div>
@endsection
