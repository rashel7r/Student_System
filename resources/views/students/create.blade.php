@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Add New Student</h2>
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif
    <form action="{{ route('students.store') }}" method="POST">
        @csrf
        <div class="row">
            <div class="col-md-6 mb-3">
                <label>First Name</label>
                <input type="text" name="fname" class="form-control" required value="{{ old('fname') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Last Name</label>
                <input type="text" name="lname" class="form-control" required value="{{ old('lname') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Email</label>
                <input type="email" name="email" class="form-control" required value="{{ old('email') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Phone</label>
                <input type="text" name="phone" class="form-control" required value="{{ old('phone') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Date of Birth</label>
                <input type="date" name="dateofbirth" class="form-control" required value="{{ old('dateofbirth') }}">
            </div>
            <div class="col-md-6 mb-3">
                <label>Gender</label>
                <select name="gender" class="form-control" required>
                    <option value="">Select Gender</option>
                    <option value="Male" {{ old('gender') == 'Male' ? 'selected' : '' }}>Male</option>
                    <option value="Female" {{ old('gender') == 'Female' ? 'selected' : '' }}>Female</option>
                    <option value="Other" {{ old('gender') == 'Other' ? 'selected' : '' }}>Other</option>
                </select>
            </div>
            <div class="col-md-6 mb-3">
            <select name="course" class="form-control" required>
                    <option value="">Select Course</option>
                    <option value="IT" {{ old('gender') == 'IT' ? 'selected' : '' }}>IT</option>
                    <option value="Business" {{ old('gender') == 'Business' ? 'selected' : '' }}>Business</option>
                    <option value="Arts" {{ old('gender') == 'Arts' ? 'selected' : '' }}>Arts</option>
                </select>
                
            </div>
            <div class="col-md-6 mb-3">
            <select name="status" class="form-control" required>
                    <option value="">Select Status</option>
                    <option value="Active" {{ old('status') == 'Active' ? 'selected' : '' }}>Active</option>
                    <option value="Inactive" {{ old('status') == 'Inactive' ? 'selected' : '' }}>Inactive</option>
                </select>
               
            </div>
        </div>
        <button type="submit" class="btn btn-success">Submit</button>
        <a href="{{ route('students.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection