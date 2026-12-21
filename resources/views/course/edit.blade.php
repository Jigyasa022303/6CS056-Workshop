
@extends('layouts.app')

@section('title', 'Edit Course | Student Management System')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    <!-- Page Heading -->
    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
            Academic Management
        </p>

        <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
            Edit Course
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Update the course information and academic details.
        </p>
    </div>

    <!-- Form Card -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
            <h3 class="text-lg font-bold text-slate-900">
                Course Information
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Make the necessary changes below.
            </p>
        </div>

        <form action="{{ route('courses.update', $course) }}"
              method="POST"
              class="space-y-6 p-6">

            @csrf
            @method('PUT')

            <!-- Course Name -->
            <x-form-input
                name="name"
                label="Course Name"
                :value="$course->name"
                required
            />

            <!-- Description -->
            <x-form-textarea
                name="description"
                label="Course Description"
                rows="4"
                :value="$course->description"
                placeholder="Write a short description of the course..."
            />

            <!-- Duration and Fee -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <x-form-input
                    name="duration"
                    label="Duration (Months)"
                    type="number"
                    :value="$course->duration"
                    min="1"
                    required
                />

                <x-form-input
                    name="fee"
                    label="Course Fee (Rs.)"
                    type="number"
                    :value="$course->fee"
                    min="0"
                    step="0.01"
                    required
                />

            </div>

            <!-- Difficulty and Status -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <x-form-select
                    name="difficulty"
                    label="Difficulty Level"
                    :options="[
                        'Easy' => 'Easy',
                        'Medium' => 'Medium',
                        'Hard' => 'Hard'
                    ]"
                    :value="$course->difficulty"
                    :placeholder="null"
                    required
                />

                <x-form-select
                    name="is_active"
                    label="Course Status"
                    :options="[
                        '1' => 'Active',
                        '0' => 'Inactive'
                    ]"
                    :value="$course->is_active ? '1' : '0'"
                    :placeholder="null"
                    required
                />

            </div>

            <!-- Buttons -->
            <div class="flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-100"
                >
                    Update Course
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
