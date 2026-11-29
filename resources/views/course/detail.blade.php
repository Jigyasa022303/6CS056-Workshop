@extends('layouts.app')

@section('title', 'Course Details')

@section('content')

<h2>Course Details</h2>

<p><strong>ID:</strong> {{ $course->id }}</p>
<p><strong>Name:</strong> {{ $course->name }}</p>
<p><strong>Description:</strong> {{ $course->description ?? 'Not provided' }}</p>
<p><strong>Duration:</strong> {{ $course->duration }} months</p>
<p><strong>Fee:</strong> Rs. {{ $course->fee }}</p>
<p><strong>Difficulty:</strong> {{ $course->difficulty }}</p>
<p><strong>Status:</strong> {{ $course->is_active ? 'Active' : 'Inactive' }}</p>

<br>

<a href="{{ route('courses.edit', $course) }}">Edit Course</a>

<br><br>

<a href="{{ route('courses.index') }}">Back to Courses</a>

@endsection
