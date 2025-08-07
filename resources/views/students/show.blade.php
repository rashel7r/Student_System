@extends('layouts.app')

@section('content')
<div class="container mt-4">
    <h2>Student Details</h2>
    <div class="card">
        <div class="card-body">
            <h5 class="card-title">{{ $student->fname }} {{ $student->lname }}</h5>
            <p class="card-text"><strong>Email:</strong> {{ $student->email }}</p>
            <p class="card-text"><strong>Phone:</strong> {{ $student->phone }}</p>
            <p class="card-text"><strong>Date of Birth:</strong> {{ $student->dateofbirth }}</p>
            <p class="card-text"><strong>Gender:</strong> {{ $student->gender }}</p>
            <p class="card-text"><strong>Course:</strong> {{ $student->course }}</p>
            <p class="card-text"><strong>Status:</strong> {{ $student->status }}</p>
            <a href="{{ route('students.index') }}" class="btn btn-secondary">Back to List</a>
            <a href="{{ route('students.edit', $student->id) }}" class="btn btn-warning">Edit</a>
        </div>
    </div>
</div>
@endsection