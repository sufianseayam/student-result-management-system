@extends('layouts.app')

@section('content')
<div class="row">
    <div class="col-md-3">
        <div class="list-group">
            <a href="{{ route('admin.dashboard') }}" class="list-group-item list-group-item-action active">Dashboard</a>
            <a href="{{ route('admin.students.index') }}" class="list-group-item list-group-item-action">Manage Students</a>
            <a href="{{ route('admin.subjects.index') }}" class="list-group-item list-group-item-action">Manage Subjects</a>
            <a href="{{ route('admin.marks.create') }}" class="list-group-item list-group-item-action">Add Marks</a>
        </div>
    </div>
    <div class="col-md-9">
        <div class="card shadow-sm">
            <div class="card-header bg-primary text-white">
                Admin Dashboard
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 mb-3">
                        <div class="card border-info">
                            <div class="card-body">
                                <h5>Total Students</h5>
                                <h2>{{ $totalStudents ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-success">
                            <div class="card-body">
                                <h5>Passed Students</h5>
                                <h2>{{ $passedStudents ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-4 mb-3">
                        <div class="card border-danger">
                            <div class="card-body">
                                <h5>Failed Students</h5>
                                <h2>{{ $failedStudents ?? 0 }}</h2>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
