@extends('admin.dashboard')

@section('content')
<div class="container mt-5">
    <h2>Lesson Content List</h2>

    <a href="{{ route('admin.lesson-content.create') }}" class="btn btn-success mb-3">Upload New Content</a>

    @if($contents->count())
        <table class="table table-bordered">
            <thead class="table-secondary">
                <tr>
                    <th>Title</th>
                    <th>Type</th>
                    <th>File</th>
                    <th>Uploaded At</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($contents as $content)
                <tr>
                    <td>{{ $content->title }}</td>
                    <td>{{ ucfirst($content->type) }}</td>
                    <td>
                        @if($content->type == 'pdf')
                            <a href="{{ asset('storage/' . $content->file_path) }}" target="_blank">View PDF</a>
                        @elseif(in_array($content->type, ['video', 'animation']))
                            <video width="200" controls>
                                <source src="{{ asset('storage/' . $content->file_path) }}" type="video/mp4">
                                Your browser does not support the video tag.
                            </video>
                        @else
                            <a href="{{ asset('storage/' . $content->file_path) }}" target="_blank">Download</a>
                        @endif
                    </td>
                    <td>{{ $content->created_at->format('d M, Y') }}</td>
                    <td>
                        <a href="{{ route('admin.lesson-content.edit', $content->id) }}" class="btn btn-sm btn-warning">Edit</a>

                        <form action="{{ route('admin.lesson-content.destroy', $content->id) }}" method="POST" style="display:inline-block" onsubmit="return confirm('Are you sure to delete this content?');">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">Delete</button>
                        </form>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>

        {{ $contents->links() }}

    @else
        <p>No lesson content uploaded yet.</p>
    @endif
</div>
@endsection
