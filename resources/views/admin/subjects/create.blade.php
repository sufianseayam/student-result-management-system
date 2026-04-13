@extends('layouts.app')

@section('content')
<div class="card shadow-sm mt-4 mx-auto" style="max-width: 600px;">
    <div class="card-header bg-primary text-white">
        Add New Subject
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
        <form action="{{ route('admin.subjects.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="name" class="form-label">Subject Name</label>
                <input type="text" name="name" id="name" class="form-control" required placeholder="e.g. Mathematics">
            </div>
            
            <div class="mb-3">
                <label for="code" class="form-label">Subject Code</label>
                <input type="text" name="code" id="code" class="form-control" required placeholder="e.g. MATH101">
            </div>

            <button type="submit" class="btn btn-primary w-100">Save Subject</button>
            <a href="{{ route('admin.subjects.index') }}" class="btn btn-secondary w-100 mt-2">Cancel</a>
        </form>
    </div>
</div>
@endsection
