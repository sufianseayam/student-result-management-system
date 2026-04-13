@extends('layouts.app')

@section('content')
<div class="card shadow-sm mt-4 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        Add Marks
    </div>
    <div class="card-body">
        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.marks.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="student_id" class="form-label">Select Student</label>
                <select name="student_id" id="student_id" class="form-select" required>
                    <option value="">-- Select Student --</option>
                    @foreach($students ?? [] as $student)
                        <option value="{{ $student->id }}">{{ $student->name }} ({{ $student->roll_number }})</option>
                    @endforeach
                </select>
            </div>
            
            <div class="mb-3">
                <label for="subject_id" class="form-label">Select Subject</label>
                <select name="subject_id" id="subject_id" class="form-select" required>
                    <option value="">-- Select Subject --</option>
                    @foreach($subjects ?? [] as $subject)
                        <option value="{{ $subject->id }}">{{ $subject->name }} ({{ $subject->code }})</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="marks_obtained" class="form-label">Marks Obtained (Out of 100)</label>
                <input type="number" name="marks_obtained" id="marks_obtained" class="form-control" min="0" max="100" required>
            </div>

            <button type="submit" class="btn btn-primary w-100">Save Marks</button>
        </form>
    </div>
</div>
@endsection
