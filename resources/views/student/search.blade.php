@extends('layouts.app')

@section('content')
<div class="row justify-content-center mt-5">
    <div class="col-md-6">
        <div class="card shadow">
            <div class="card-header bg-success text-white text-center">
                <h4>Check Your Result</h4>
            </div>
            <div class="card-body">
                @if(session('error'))
                    <div class="alert alert-danger">{{ session('error') }}</div>
                @endif
                <form action="{{ route('student.dashboard') }}" method="GET">
                    <div class="mb-3">
                        <label class="form-label" for="roll_number">Enter Your Roll Number</label>
                        <input type="text" class="form-control" id="roll_number" name="roll_number" required placeholder="e.g. ROLL1001">
                    </div>
                    <button type="submit" class="btn btn-success w-100">Find My Result</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
