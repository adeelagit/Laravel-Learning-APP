@extends('admin.dashboard')

@section('content')
<div class="container mt-4">
    <h2>Reply to Feedback</h2>

    <div class="card mb-3 shadow-sm">
        <div class="card-body">
            <p><strong>Student:</strong> {{ $feedback->student->name ?? 'N/A' }}</p>
            <p><strong>Type:</strong> {{ ucfirst($feedback->type) }}</p>
            <p><strong>Message:</strong> {{ $feedback->message }}</p>
        </div>
    </div>

    <form method="POST" action="{{ route('admin.feedbacks.reply.submit', $feedback->id) }}">
        @csrf
        <div class="mb-3">
            <label for="admin_reply" class="form-label">Admin Reply</label>
            <textarea name="admin_reply" id="admin_reply" class="form-control" rows="4" required>{{ old('admin_reply', $feedback->admin_reply) }}</textarea>
        </div>
        <button type="submit" class="btn btn-success">Submit Reply</button>
        <a href="{{ route('admin.feedbacks.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
