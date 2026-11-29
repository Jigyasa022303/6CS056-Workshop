@extends('layouts.app')

@section('title', 'Courses List')

@section('content')

<h2>Courses List</h2>

<a href="{{ route('courses.create') }}">Create New Course</a>

<br><br>

@forelse($courses as $course)

    <hr>

    <h3>{{ $course->name }}</h3>

    <p>Description: {{ $course->description }}</p>
    <p>Duration: {{ $course->duration }} months</p>
    <p>Fee: Rs. {{ $course->fee }}</p>
    <p>Difficulty: {{ $course->difficulty }}</p>
    <p>Status: {{ $course->is_active ? 'Active' : 'Inactive' }}</p>

    <a href="{{ route('courses.show', $course) }}">View</a> |

    <a href="{{ route('courses.edit', $course) }}">Edit</a> |

    <form action="{{ route('courses.destroy', $course) }}"
          method="POST" style="display:inline;">
        @csrf
        @method('DELETE')

        <button type="submit"
            onclick="return confirm('Are you sure?')">
            Delete
        </button>
    </form>

    <br><br>

@empty
    <p>No courses found.</p>
@endforelse

@endsection
