@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Practice Questions</h2>

    <a href="{{ route('admin.practice-questions.create') }}" class="btn btn-primary mb-3">Add New Question</a>


    <table class="table table-bordered table-striped">
        <thead>
            <tr>
                <th>#</th>
                <th>Grade</th>
                <th>Topic</th>
                <th>Question</th>
                <th>Type</th>
                <th>Options</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($questions as $index => $question)
                <tr>
                    <td>{{ $index + 1 }}</td>
                    <td>{{ $question->grade->name ?? '-' }}</td>
                    <td>{{ $question->topic->title ?? '-' }}</td>
                    <td>{{ $question->question_text }}</td>
                    <td>{{ ucfirst($question->question_type) }}</td>
                    <td>
                        <ul class="list-unstyled mb-0">
                            @foreach($question->options as $opt)
                                <li>
                                    @if($question->question_type === 'radio')
                                        <input type="radio" disabled {{ $opt->is_correct ? 'checked' : '' }}>
                                    @else
                                        <input type="checkbox" disabled {{ $opt->is_correct ? 'checked' : '' }}>
                                    @endif
                                    <span class="{{ $opt->is_correct ? 'fw-bold text-success' : '' }}">
                                        {{ $opt->option_text }}
                                    </span>
                                </li>
                            @endforeach
                        </ul>
                    </td>
                    <td>
                        <a href="{{ route('admin.practice-questions.edit', $question->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <form action="{{ route('admin.practice-questions.destroy', $question->id) }}" method="POST" style="display:inline-block;">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Delete this question?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No questions found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
