
@extends('layouts.app')

@section('title', 'Courses | Student Management System')

@section('content')

<div class="space-y-8">

    <!-- Page Heading -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                Academic Management
            </p>
            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
                Courses
            </h2>
            <p class="mt-2 text-sm text-slate-500">
                Manage course information, fees and academic details.
            </p>
        </div>

        <a href="{{ route('courses.create') }}"
           class="inline-flex items-center justify-center gap-2 rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            <span class="text-lg">+</span>
            Add New Course
        </a>
    </div>

    <!-- Search Section -->
    <div class="rounded-xl border border-slate-200 bg-white p-5 shadow-sm">
        <label for="courseSearch" class="mb-2 block text-sm font-semibold text-slate-700">
            Search Courses
        </label>

        <div class="relative">
            <input
                type="text"
                id="courseSearch"
                placeholder="Search by course name..."
                class="w-full rounded-lg border border-slate-300 bg-slate-50 px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
            >
        </div>

        <p id="searchStatus" class="mt-3 text-xs text-slate-500" aria-live="polite"></p>
    </div>

    <!-- Course Results -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 px-6 py-5">
            <h3 class="text-lg font-bold text-slate-900">
                All Courses
            </h3>
            <p class="mt-1 text-sm text-slate-500">
                View and manage available courses.
            </p>
        </div>

        <div id="courseResults" class="divide-y divide-slate-100">

            @forelse($courses as $course)

                <div class="p-6 transition hover:bg-slate-50">

                    <div class="flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">

                        <div class="min-w-0 flex-1">

                            <div class="flex flex-wrap items-center gap-3">
                                <h3 class="text-lg font-bold text-slate-900">
                                    {{ $course->name }}
                                </h3>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $course->difficulty === 'Easy' ? 'bg-green-100 text-green-700' : ($course->difficulty === 'Medium' ? 'bg-amber-100 text-amber-700' : 'bg-red-100 text-red-700') }}">
                                    {{ $course->difficulty }}
                                </span>

                                <span class="rounded-full px-3 py-1 text-xs font-semibold
                                    {{ $course->is_active ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600' }}">
                                    {{ $course->is_active ? 'Active' : 'Inactive' }}
                                </span>
                            </div>

                            <p class="mt-2 max-w-2xl text-sm leading-6 text-slate-500">
                                {{ $course->description ?: 'No description available.' }}
                            </p>

                            <div class="mt-4 flex flex-wrap gap-x-8 gap-y-3 text-sm">

                                <div>
                                    <span class="text-slate-400">Duration</span>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        {{ $course->duration }} months
                                    </p>
                                </div>

                                <div>
                                    <span class="text-slate-400">Course Fee</span>
                                    <p class="mt-1 font-semibold text-slate-800">
                                        Rs. {{ number_format((float) $course->fee, 2) }}
                                    </p>
                                </div>

                            </div>

                        </div>

                        <div class="flex flex-wrap items-center gap-2">

                            <a href="{{ route('courses.show', $course) }}"
                               class="rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                                View
                            </a>

                            <a href="{{ route('courses.edit', $course) }}"
                               class="rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 transition hover:bg-blue-100">
                                Edit
                            </a>

                            <form action="{{ route('courses.destroy', $course) }}"
                                  method="POST"
                                  onsubmit="return confirm('Are you sure you want to delete this course?')">
                                @csrf
                                @method('DELETE')

                                <button type="submit"
                                    class="rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 transition hover:bg-red-100">
                                    Delete
                                </button>
                            </form>

                        </div>

                    </div>

                </div>

            @empty

                <div class="px-6 py-16 text-center">
                    <div class="text-4xl">📚</div>
                    <h3 class="mt-4 text-lg font-semibold text-slate-800">
                        No courses available
                    </h3>
                    <p class="mt-2 text-sm text-slate-500">
                        Start by adding your first course.
                    </p>
                </div>

            @endforelse

        </div>
    </div>

</div>

<script>
document.addEventListener('DOMContentLoaded', function () {

    const searchInput = document.getElementById('courseSearch');
    const courseResults = document.getElementById('courseResults');
    const searchStatus = document.getElementById('searchStatus');

    let debounceTimer;
    let controller;

    searchInput.addEventListener('input', function () {

        clearTimeout(debounceTimer);

        if (controller) {
            controller.abort();
        }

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
                    const emptyMessage = document.createElement('div');
                    emptyMessage.className = 'px-6 py-12 text-center text-sm text-slate-500';
                    emptyMessage.textContent = 'No courses found.';
                    courseResults.appendChild(emptyMessage);

                    searchStatus.textContent = '';
                    return;
                }

                courses.forEach(course => {

                    const courseDiv = document.createElement('div');
                    courseDiv.className = 'p-6 transition hover:bg-slate-50';

                    const topRow = document.createElement('div');
                    topRow.className = 'flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between';

                    const details = document.createElement('div');
                    details.className = 'min-w-0 flex-1';

                    const headingRow = document.createElement('div');
                    headingRow.className = 'flex flex-wrap items-center gap-3';

                    const heading = document.createElement('h3');
                    heading.className = 'text-lg font-bold text-slate-900';
                    heading.textContent = course.name;

                    const difficulty = document.createElement('span');
                    difficulty.className = 'rounded-full px-3 py-1 text-xs font-semibold ' +
                        (course.difficulty === 'Easy' ? 'bg-green-100 text-green-700' :
                        course.difficulty === 'Medium' ? 'bg-amber-100 text-amber-700' :
                        'bg-red-100 text-red-700');
                    difficulty.textContent = course.difficulty;

                    const status = document.createElement('span');
                    status.className = 'rounded-full px-3 py-1 text-xs font-semibold ' +
                        (course.is_active ? 'bg-blue-100 text-blue-700' : 'bg-slate-100 text-slate-600');
                    status.textContent = course.is_active ? 'Active' : 'Inactive';

                    headingRow.appendChild(heading);
                    headingRow.appendChild(difficulty);
                    headingRow.appendChild(status);

                    const description = document.createElement('p');
                    description.className = 'mt-2 max-w-2xl text-sm leading-6 text-slate-500';
                    description.textContent = course.description || 'No description available.';

                    const info = document.createElement('div');
                    info.className = 'mt-4 flex flex-wrap gap-x-8 gap-y-3 text-sm';

                    const duration = document.createElement('p');
                    duration.className = 'font-semibold text-slate-800';
                    duration.textContent = 'Duration: ' + course.duration + ' months';

                    const fee = document.createElement('p');
                    fee.className = 'font-semibold text-slate-800';
                    fee.textContent = 'Course Fee: Rs. ' + course.fee;

                    info.appendChild(duration);
                    info.appendChild(fee);

                    details.appendChild(headingRow);
                    details.appendChild(description);
                    details.appendChild(info);

                    const actions = document.createElement('div');
                    actions.className = 'flex flex-wrap items-center gap-2';

                    const showUrl = @json(route('courses.show', ['course' => '__ID__']));
                    const editUrl = @json(route('courses.edit', ['course' => '__ID__']));
                    const deleteUrl = @json(route('courses.destroy', ['course' => '__ID__']));

                    function createLink(label, url, classes) {
                        const link = document.createElement('a');
                        link.href = url;
                        link.className = classes;
                        link.textContent = label;
                        return link;
                    }

                    actions.appendChild(createLink(
                        'View',
                        showUrl.replace('__ID__', course.id),
                        'rounded-lg border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-100'
                    ));

                    actions.appendChild(createLink(
                        'Edit',
                        editUrl.replace('__ID__', course.id),
                        'rounded-lg border border-blue-200 bg-blue-50 px-4 py-2 text-sm font-semibold text-blue-700 hover:bg-blue-100'
                    ));

                    const deleteForm = document.createElement('form');
                    deleteForm.method = 'POST';
                    deleteForm.action = deleteUrl.replace('__ID__', course.id);
                    deleteForm.onsubmit = function () {
                        return confirm('Are you sure you want to delete this course?');
                    };

                    const csrf = document.createElement('input');
                    csrf.type = 'hidden';
                    csrf.name = '_token';
                    csrf.value = document.querySelector('meta[name="csrf-token"]')?.content || '';

                    const method = document.createElement('input');
                    method.type = 'hidden';
                    method.name = '_method';
                    method.value = 'DELETE';

                    const deleteButton = document.createElement('button');
                    deleteButton.type = 'submit';
                    deleteButton.className = 'rounded-lg border border-red-200 bg-red-50 px-4 py-2 text-sm font-semibold text-red-600 hover:bg-red-100';
                    deleteButton.textContent = 'Delete';

                    deleteForm.appendChild(csrf);
                    deleteForm.appendChild(method);
                    deleteForm.appendChild(deleteButton);

                    actions.appendChild(deleteForm);

                    topRow.appendChild(details);
                    topRow.appendChild(actions);
                    courseDiv.appendChild(topRow);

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
