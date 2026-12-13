
@extends('layouts.app')

@section('title', 'Courses List')

@section('content')

<h2>Courses List</h2>

<a href="{{ route('courses.create') }}">Create New Course</a>

<br><br>

<!-- Course Search -->
<input
    type="text"
    id="courseSearch"
    placeholder="Search courses by name..."
>

<p id="searchStatus"></p>

<!-- Courses will appear here -->
<div id="courseResults">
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
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('courseSearch');
    const courseResults = document.getElementById('courseResults');
    const searchStatus = document.getElementById('searchStatus');

    let debounceTimer;
    let controller;

    // Search when user types
    searchInput.addEventListener('input', function () {

        // Clear previous timer
        clearTimeout(debounceTimer);

        // Cancel previous request
        if (controller) {
            controller.abort();
        }

        // Wait 500ms before sending request
        debounceTimer = setTimeout(function () {

            const searchValue = searchInput.value.trim();

            controller = new AbortController();

            searchStatus.textContent = 'Searching...';

            fetch(`{{ route('courses.index') }}?search=${encodeURIComponent(searchValue)}`, {
                headers: {
                    'Accept': 'application/json'
                },
                signal: controller.signal
            })
            .then(response => {
                if (!response.ok) {
                    throw new Error('Server error: ' + response.status);
                }

                return response.json();
            })
            .then(courses => {

                courseResults.innerHTML = '';

                if (courses.length === 0) {
                    courseResults.textContent = 'No courses found.';
                    searchStatus.textContent = '';
                    return;
                }

                courses.forEach(course => {

                    const courseDiv = document.createElement('div');

                    const heading = document.createElement('h3');
                    heading.textContent = course.name;

                    const description = document.createElement('p');
                    description.textContent = 'Description: ' + course.description;

                    const duration = document.createElement('p');
                    duration.textContent = 'Duration: ' + course.duration + ' months';

                    const fee = document.createElement('p');
                    fee.textContent = 'Fee: Rs. ' + course.fee;

                    const difficulty = document.createElement('p');
                    difficulty.textContent = 'Difficulty: ' + course.difficulty;

                    const status = document.createElement('p');
                    status.textContent = 'Status: ' + (course.is_active ? 'Active' : 'Inactive');

                    courseDiv.appendChild(heading);
                    courseDiv.appendChild(description);
                    courseDiv.appendChild(duration);
                    courseDiv.appendChild(fee);
                    courseDiv.appendChild(difficulty);
                    courseDiv.appendChild(status);

                    courseResults.appendChild(courseDiv);

                });

                searchStatus.textContent = 'Search completed.';
            })
            .catch(error => {

                if (error.name === 'AbortError') {
                    return;
                }

                console.error(error);
                searchStatus.textContent = 'Unable to search courses. Please try again.';
            });

        }, 500);

    });

});
</script>

@endsection
