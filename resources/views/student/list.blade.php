@extends('layouts.app')

@section('title', 'Students List')

@section('content')

<h2>Students List</h2>

<a href="{{ route('students.create') }}">Create New Student</a>

<br><br>

@forelse($students as $student)

    <hr>

    <h3>{{ $student->name }}</h3>

    <p>Email: {{ $student->email }}</p>
    <p>Phone: {{ $student->phone }}</p>

    <a href="{{ route('students.show', $student) }}">View</a> |

    <a href="{{ route('students.edit', $student) }}">Edit</a> |

    <form action="{{ route('students.destroy', $student) }}"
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
    <p>No students found.</p>
@endforelse

@endsection
