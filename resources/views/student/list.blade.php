
@extends('layouts.app')

@section('title', 'Students List')

@section('content')

<h2>Students List</h2>

<a href="{{ route('students.create') }}">Create New Student</a>

<br><br>

<!-- Student Search -->
<input
    type="text"
    id="studentSearch"
    placeholder="Search students by name..."
>

<p id="searchStatus"></p>

<!-- Student Results -->
<div id="studentResults">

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

</div>

<!-- Pagination Controls -->
<div id="paginationControls">

    <button id="previousButton" disabled>Previous</button>

    <span id="pageInfo">
        Page {{ $students->currentPage() }} of {{ $students->lastPage() }}
    </span>

    <button id="nextButton"
        {{ $students->hasMorePages() ? '' : 'disabled' }}>
        Next
    </button>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('studentSearch');
    const studentResults = document.getElementById('studentResults');
    const searchStatus = document.getElementById('searchStatus');
    const previousButton = document.getElementById('previousButton');
    const nextButton = document.getElementById('nextButton');
    const pageInfo = document.getElementById('pageInfo');

    let currentPage = 1;
    let lastPage = {{ $students->lastPage() }};
    let debounceTimer;
    let controller;

    // Laravel URLs and CSRF token
    const studentsUrl = @json(route('students.index'));
    const showUrl = @json(route('students.show', ['student' => '__ID__']));
    const editUrl = @json(route('students.edit', ['student' => '__ID__']));
    const csrfToken = @json(csrf_token());

    // Load students using Fetch API
    function loadStudents(page = 1) {

        if (controller) {
            controller.abort();
        }

        controller = new AbortController();

        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            page: page
        });

        searchStatus.textContent = 'Loading students...';

        fetch(`${studentsUrl}?${params.toString()}`, {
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
        .then(result => {

            currentPage = result.current_page;
            lastPage = result.last_page;

            studentResults.innerHTML = '';

            if (result.data.length === 0) {
                studentResults.textContent = 'No students found.';
            }

            result.data.forEach(student => {

                const div = document.createElement('div');

                const heading = document.createElement('h3');
                heading.textContent = student.name;

                const email = document.createElement('p');
                email.textContent = 'Email: ' + (student.email || '');

                const phone = document.createElement('p');
                phone.textContent = 'Phone: ' + (student.phone || '');

                const showLink = document.createElement('a');
                showLink.href = showUrl.replace('__ID__', student.id);
                showLink.textContent = 'View';

                const editLink = document.createElement('a');
                editLink.href = editUrl.replace('__ID__', student.id);
                editLink.textContent = 'Edit';

                const separator = document.createTextNode(' | ');

                const deleteForm = document.createElement('form');
                deleteForm.method = 'POST';
                deleteForm.action = showUrl.replace('__ID__', student.id);
                deleteForm.style.display = 'inline';

                const token = document.createElement('input');
                token.type = 'hidden';
                token.name = '_token';
                token.value = csrfToken;

                const method = document.createElement('input');
                method.type = 'hidden';
                method.name = '_method';
                method.value = 'DELETE';

                const deleteButton = document.createElement('button');
                deleteButton.type = 'submit';
                deleteButton.textContent = 'Delete';

                deleteButton.addEventListener('click', function (event) {
                    if (!confirm('Are you sure?')) {
                        event.preventDefault();
                    }
                });

                deleteForm.appendChild(token);
                deleteForm.appendChild(method);
                deleteForm.appendChild(deleteButton);

                div.appendChild(document.createElement('hr'));
                div.appendChild(heading);
                div.appendChild(email);
                div.appendChild(phone);
                div.appendChild(showLink);
                div.appendChild(separator);
                div.appendChild(editLink);
                div.appendChild(document.createTextNode(' | '));
                div.appendChild(deleteForm);

                studentResults.appendChild(div);
            });

            pageInfo.textContent =
                `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

            searchStatus.textContent =
                `Total students found: ${result.total}`;
        })
        .catch(error => {

            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            searchStatus.textContent =
                'Unable to load students. Please try again.';
        });
    }

    // Debouncing: wait 500ms after typing
    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        if (controller) {
            controller.abort();
        }

        debounceTimer = setTimeout(function () {
            loadStudents(1);
        }, 500);
    });

    // Previous page
    previousButton.addEventListener('click', function () {
        if (currentPage > 1) {
            loadStudents(currentPage - 1);
        }
    });

    // Next page
    nextButton.addEventListener('click', function () {
        if (currentPage < lastPage) {
            loadStudents(currentPage + 1);
        }
    });

});
</script>

@endsection
