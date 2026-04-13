@extends('layouts.app')

@section('content')
<div class="card shadow-sm mt-4 mx-auto" style="max-width: 800px;">
    <div class="card-header bg-success text-white">
        Student Result - {{ $student->name ?? 'Unknown' }} ({{ $student->roll_number ?? 'N/A' }})
    </div>
    <div class="card-body">
        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        @if(isset($marks) && $marks->count() > 0)
            <table class="table table-bordered table-striped mt-3">
                <thead class="table-dark">
                    <tr>
                        <th>Subject Name</th>
                        <th>Subject Code</th>
                        <th>Marks Obtained</th>
                        <th>Total Marks</th>
                        <th>Grade</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($marks as $mark)
                    <tr>
                        <td>{{ $mark->subject->name }}</td>
                        <td>{{ $mark->subject->code }}</td>
                        <td>{{ $mark->marks_obtained }}</td>
                        <td>{{ $mark->total_marks }}</td>
                        <td><strong>{{ $mark->grade }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
            
            <div class="alert {{ $hasFailed ? 'alert-danger' : 'alert-success' }} mt-4 text-center">
                <h4>Overall GPA: <strong>{{ $gpa }}</strong></h4>
                <h5>Status: {{ $hasFailed ? 'FAILED' : 'PASSED' }}</h5>
            </div>
        @else
            <p class="text-center text-muted">No marks uploaded yet.</p>
        @endif
    </div>
</div>
@endsection
