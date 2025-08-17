@extends('layouts.student')

@section('content')
<div class="container mt-4">
    <h2>💬 Feedback</h2>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('student.feedback.store') }}">
                @csrf
                <div class="mb-3">
                    <label for="type" class="form-label">Feedback Type</label>
                    <select name="type" id="type" class="form-select" required>
                        <option value="lesson">Lesson</option>
                        <option value="quiz">Quiz</option>
                        <option value="game">Game</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label for="message" class="form-label">Message</label>
                    <textarea name="message" id="message" rows="4" class="form-control" required></textarea>
                </div>
                <button type="submit" class="btn btn-primary">Submit Feedback</button>
            </form>
        </div>
    </div>

    <h4>Past Feedback</h4>
    @if($feedbacks && $feedbacks->count())
        @foreach($feedbacks as $f)
            <div class="card mb-2 shadow-sm">
                <div class="card-body">
                    <span class="badge {{ $f->status == 'addressed' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($f->status) }}
                    </span>
                    <span class="">{{ ucfirst($f->type) }}</span>
                    <p class="mt-1">{{ $f->message }}</p>
                    @if($f->admin_reply)
                        <div class="alert alert-info mt-2">
                            <strong>Admin Reply:</strong> {{ $f->admin_reply }}
                        </div>
                    @endif
                    <small class="text-muted">{{ $f->created_at->format('d M Y H:i') }}</small>
                </div>
            </div>
            
        @endforeach
    @else
        <P>{{ 'No feedback yet.'}}</p>
    @endif

</div>
@endsection
