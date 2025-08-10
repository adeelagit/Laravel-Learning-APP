@extends('admin.dashboard')

@section('content')
<div class="bg-white p-3 rounded shadow">
    <h4>Edit Student</h4>

    <form method="POST" action="{{ route('admin.students.update', encrypt($student->id)) }}">
        @csrf
        @method("PUT")

        <div class="mb-3">
            <label for="name" class="form-label">Name</label>
            <input type="text" name="name" id="name" class="form-control" value="{{ old('name', $student->name) }}" readonly>  
        </div>

        <div class="mb-3">
            <label for="email" class="form-label">Email</label>
            <input type="email" name="email" id="email" 
                class="form-control"
                value="{{ old('email', $student->email) }}" readonly>
        </div>

        <div class="mb-3">
            <label for="grade" class="form-label">Grade</label>
            <select name="grade" id="grade" class="form-select" readonly>
                <option value="">Select Grade</option>
                @foreach(['Grade 1','Grade 2','Grade 3','Grade 4'] as $grade)
                    <option value="{{ $grade }}" {{ old('grade', $student->grade) == $grade ? 'selected' : '' }}>
                        {{ $grade }}
                    </option>
                @endforeach
            </select>
        </div>

        <div class="mb-3">
            <label class="form-label">Status</label>
            <select name="status" class="form-select @error('status') is-invalid @enderror" required>
                <option value="1" {{ old('status', $student->status) == 1 ? 'selected' : '' }}>Active</option>
                <option value="0" {{ old('status', $student->status) == 0 ? 'selected' : '' }}>Inactive</option>
            </select>
            @error('status')
                <div class="invalid-feedback">{{ $message }}</div>
            @enderror
        </div>

        <button type="submit" class="btn btn-success">Update Student</button>
        <a href="{{ route('admin.students') }}" class="btn btn-secondary ms-2">Cancel</a>
    </form>
</div>
@endsection
