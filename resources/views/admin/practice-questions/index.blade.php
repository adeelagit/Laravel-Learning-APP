@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Practice Questions</h2>

    <a href="{{ route('admin.practice-questions.create') }}" class="btn btn-primary mb-3">Add New Question</a>

    @if($questions->count())
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Grade</th>
                    <th>Topic</th>
                    <th>Question</th>
                    <th>Correct Answer</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($questions as $question)
                <tr>
                    <td>{{ $question->grade->name }}</td>
                    <td>{{ $question->topic->title }}</td>
                    <td>{{ $question->question_text }}</td>
                    <td>{{ $question->correct_answer }}</td>
                    <td>
                        <a href="{{ route('admin.practice-questions.edit', $question->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.practice-questions.destroy', $question->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Delete this question?');">
                            @csrf
                            @method('DELETE')
                            <button class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $questions->links() }}

    @else
        <p>No practice questions found.</p>
    @endif
</div>
@endsection
