
@extends('layouts.app')

@section('title', 'Students | Student Management System')

@section('content')

<div class="space-y-8">

    <!-- Page Heading -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                Student Administration
            </p>

            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
                Students
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                View student profiles, contact information and records.
            </p>
        </div>

        @if(auth()->user()->role === 'admin')
            <a href="{{ route('students.create') }}"
               class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
                <span class="text-lg">+</span>
                Add New Student
            </a>
        @endif
    </div>

    <!-- Student Records Card -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <!-- Search Header -->
        <div class="border-b border-slate-200 px-6 py-5">

            <div>
                <h3 class="text-lg font-bold text-slate-900">
                    Student Records
                </h3>

                <p class="mt-1 text-sm text-slate-500">
                    Search and view registered students.
                </p>
            </div>

            <div class="mt-5 max-w-lg">
                <label for="studentSearch" class="mb-2 block text-sm font-semibold text-slate-700">
                    Search Students
                </label>

                <input
                    type="text"
                    id="studentSearch"
                    placeholder="Search by student name..."
                    class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                >
            </div>

            <p id="searchStatus" class="mt-3 text-xs text-slate-500" aria-live="polite"></p>

        </div>

        <!-- Student Table -->
        <div class="overflow-x-auto">

            <table class="w-full text-left text-sm">

                <thead class="bg-slate-50 text-xs uppercase tracking-wider text-slate-500">
                    <tr>
                        <th class="px-6 py-4 font-semibold">Student</th>
                        <th class="px-6 py-4 font-semibold">Email Address</th>
                        <th class="px-6 py-4 font-semibold">Phone Number</th>
                        <th class="px-6 py-4 text-center font-semibold">Actions</th>
                    </tr>
                </thead>

                <tbody id="studentResults" class="divide-y divide-slate-100">

                    @forelse($students as $student)

                        <tr class="transition hover:bg-slate-50">

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700">
                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                    </div>

                                    <span class="font-semibold text-slate-800">
                                        {{ $student->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $student->email }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4 text-slate-600">
                                {{ $student->phone ?: '—' }}
                            </td>

                            <td class="whitespace-nowrap px-6 py-4">
                                <div class="flex items-center justify-center gap-2">

                                    <!-- Both users can view -->
                                    <a href="{{ route('students.show', $student) }}"
                                       class="rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 transition hover:bg-slate-100">
                                        View
                                    </a>

                                    <!-- Only admin can edit and delete -->
                                    @if(auth()->user()->role === 'admin')

                                        <a href="{{ route('students.edit', $student) }}"
                                           class="rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 transition hover:bg-blue-100">
                                            Edit
                                        </a>

                                        <form action="{{ route('students.destroy', $student) }}"
                                              method="POST"
                                              onsubmit="return confirm('Are you sure you want to delete this student?')">
                                            @csrf
                                            @method('DELETE')

                                            <button type="submit"
                                                    class="rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 transition hover:bg-red-100">
                                                Delete
                                            </button>
                                        </form>

                                    @endif

                                </div>
                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="4" class="px-6 py-14 text-center">
                                <div class="text-4xl">👨‍🎓</div>

                                <p class="mt-3 font-semibold text-slate-800">
                                    No students found
                                </p>

                                <p class="mt-1 text-sm text-slate-500">
                                    @if(auth()->user()->role === 'admin')
                                        Add a new student to get started.
                                    @else
                                        No student records are available.
                                    @endif
                                </p>
                            </td>
                        </tr>

                    @endforelse

                </tbody>

            </table>

        </div>

        <!-- Pagination -->
        <div class="flex flex-col gap-4 border-t border-slate-200 p-5 sm:flex-row sm:items-center sm:justify-between">

            <span id="pageInfo" class="text-sm text-slate-500">
                Page {{ $students->currentPage() }} of {{ $students->lastPage() }}
            </span>

            <div class="flex items-center gap-2">

                <button
                    id="previousButton"
                    disabled
                    class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-600 transition hover:bg-slate-100 disabled:cursor-not-allowed disabled:opacity-40">
                    Previous
                </button>

                <button
                    id="nextButton"
                    {{ $students->hasMorePages() ? '' : 'disabled' }}
                    class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-semibold text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40">
                    Next
                </button>

            </div>

        </div>

    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('studentSearch');
    const studentResults = document.getElementById('studentResults');
    const searchStatus = document.getElementById('searchStatus');
    const previousButton = document.getElementById('previousButton');
    const nextButton = document.getElementById('nextButton');
    const pageInfo = document.getElementById('pageInfo');

    // Get logged-in user's role
    const isAdmin = @json(auth()->user()->role === 'admin');

    let currentPage = 1;
    let lastPage = {{ $students->lastPage() }};
    let debounceTimer;
    let controller;

    const studentsUrl = @json(route('students.index'));
    const showUrl = @json(route('students.show', ['student' => '__ID__']));
    const editUrl = @json(route('students.edit', ['student' => '__ID__']));
    const deleteUrl = @json(route('students.destroy', ['student' => '__ID__']));
    const csrfToken = @json(csrf_token());

    function loadStudents(page = 1) {

        if (controller) controller.abort();

        controller = new AbortController();

        const params = new URLSearchParams({
            search: searchInput.value.trim(),
            page: page
        });

        searchStatus.textContent = 'Loading students...';

        fetch(`${studentsUrl}?${params.toString()}`, {
            headers: { 'Accept': 'application/json' },
            signal: controller.signal
        })
        .then(response => {
            if (!response.ok) throw new Error('Server error');
            return response.json();
        })
        .then(result => {

            currentPage = result.current_page;
            lastPage = result.last_page;

            studentResults.innerHTML = '';

            if (result.data.length === 0) {

                const row = document.createElement('tr');
                const cell = document.createElement('td');

                cell.colSpan = 4;
                cell.className = 'px-6 py-14 text-center text-slate-500';
                cell.textContent = 'No students found.';

                row.appendChild(cell);
                studentResults.appendChild(row);
            }

            result.data.forEach(student => {

                const row = document.createElement('tr');
                row.className = 'transition hover:bg-slate-50';

                function createCell(value, classes) {
                    const cell = document.createElement('td');
                    cell.className = classes;
                    cell.textContent = value || '—';
                    return cell;
                }

                const nameCell = document.createElement('td');
                nameCell.className = 'whitespace-nowrap px-6 py-4';

                const nameWrapper = document.createElement('div');
                nameWrapper.className = 'flex items-center gap-3';

                const avatar = document.createElement('div');
                avatar.className = 'flex h-10 w-10 shrink-0 items-center justify-center rounded-full bg-blue-100 text-sm font-bold text-blue-700';
                avatar.textContent = student.name ? student.name.charAt(0).toUpperCase() : '?';

                const name = document.createElement('span');
                name.className = 'font-semibold text-slate-800';
                name.textContent = student.name;

                nameWrapper.append(avatar, name);
                nameCell.appendChild(nameWrapper);

                row.appendChild(nameCell);

                row.appendChild(createCell(
                    student.email,
                    'whitespace-nowrap px-6 py-4 text-slate-600'
                ));

                row.appendChild(createCell(
                    student.phone,
                    'whitespace-nowrap px-6 py-4 text-slate-600'
                ));

                const actionCell = document.createElement('td');
                actionCell.className = 'whitespace-nowrap px-6 py-4';

                const actions = document.createElement('div');
                actions.className = 'flex items-center justify-center gap-2';

                function createLink(label, url, classes) {
                    const link = document.createElement('a');
                    link.href = url;
                    link.textContent = label;
                    link.className = classes;
                    return link;
                }

                // Both users can view student details
                actions.appendChild(createLink(
                    'View',
                    showUrl.replace('__ID__', student.id),
                    'rounded-lg border border-slate-300 px-3 py-2 text-xs font-semibold text-slate-700 hover:bg-slate-100'
                ));

                // Only admins can edit and delete
                if (isAdmin) {

                    actions.appendChild(createLink(
                        'Edit',
                        editUrl.replace('__ID__', student.id),
                        'rounded-lg border border-blue-200 bg-blue-50 px-3 py-2 text-xs font-semibold text-blue-700 hover:bg-blue-100'
                    ));

                    const form = document.createElement('form');
                    form.method = 'POST';
                    form.action = deleteUrl.replace('__ID__', student.id);

                    form.addEventListener('submit', event => {
                        if (!confirm('Are you sure you want to delete this student?')) {
                            event.preventDefault();
                        }
                    });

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
                    deleteButton.className = 'rounded-lg border border-red-200 bg-red-50 px-3 py-2 text-xs font-semibold text-red-600 hover:bg-red-100';

                    form.append(token, method, deleteButton);

                    actions.append(form);
                }

                actionCell.appendChild(actions);
                row.appendChild(actionCell);

                studentResults.appendChild(row);
            });

            pageInfo.textContent = `Page ${currentPage} of ${lastPage}`;

            previousButton.disabled = currentPage <= 1;
            nextButton.disabled = currentPage >= lastPage;

            searchStatus.textContent = `Total students found: ${result.total}`;
        })
        .catch(error => {

            if (error.name === 'AbortError') return;

            console.error(error);
            searchStatus.textContent = 'Unable to load students. Please try again.';

        });
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(debounceTimer);

        if (controller) controller.abort();

        debounceTimer = setTimeout(() => loadStudents(1), 500);
    });

    previousButton.addEventListener('click', function () {
        if (currentPage > 1) loadStudents(currentPage - 1);
    });

    nextButton.addEventListener('click', function () {
        if (currentPage < lastPage) loadStudents(currentPage + 1);
    });

});
</script>

@endsection
