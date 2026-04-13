@extends('layouts.app')

@section('content')
<div class="card shadow-sm mt-4 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        Add New Student
    </div>
    <div class="card-body">
        @if($errors->any())
            <div class="alert alert-danger">
                <ul class="mb-0">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
        <form action="{{ route('admin.students.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Full Name</label>
                <input type="text" name="name" id="name" class="form-control" required placeholder="e.g. John Doe">
            </div>
            
            <div class="mb-3">
                <label for="roll_number" class="form-label">Roll Number</label>
                <input type="text" name="roll_number" id="roll_number" class="form-control" required placeholder="e.g. ROLL1234">
            </div>

            <div class="mb-3">
                <label for="class" class="form-label">Class</label>
                <input type="text" name="class" id="class" class="form-control" required placeholder="e.g. 10th Grade">
            </div>

            <button type="submit" class="btn btn-primary w-100">Save Student</button>
            <a href="{{ route('admin.students.index') }}" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
