
@extends('layouts.app')

@section('title', 'Course Details | Student Management System')

@section('content')

<div class="mx-auto max-w-5xl space-y-6">

    <!-- Page Heading -->
    <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

        <div>
            <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
                Academic Management
            </p>

            <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
                Course Details
            </h2>

            <p class="mt-2 text-sm text-slate-500">
                View complete information about this course.
            </p>
        </div>

        <a href="{{ route('courses.edit', $course) }}"
           class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
            Edit Course
        </a>

    </div>

    <!-- Course Overview -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="bg-slate-900 px-6 py-8 sm:px-8">

            <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">

                <div>
                    <p class="text-sm font-medium text-blue-300">
                        Course #{{ $course->id }}
                    </p>

                    <h3 class="mt-2 text-2xl font-bold text-white">
                        {{ $course->name }}
                    </h3>

                    <p class="mt-2 text-sm text-slate-300">
                        Course Information and Overview
                    </p>
                </div>

                <span class="inline-flex w-fit items-center rounded-full px-4 py-2 text-sm font-semibold
                    {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-slate-200 text-slate-700' }}">
                    {{ $course->is_active ? 'Active Course' : 'Inactive Course' }}
                </span>

            </div>

        </div>

        <div class="p-6 sm:p-8">

            <!-- Information Cards -->
            <div class="grid grid-cols-1 gap-5 sm:grid-cols-3">

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Duration
                    </p>

                    <p class="mt-3 text-2xl font-bold text-slate-900">
                        {{ $course->duration }}
                        <span class="text-sm font-medium text-slate-500">Months</span>
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Course Fee
                    </p>

                    <p class="mt-3 text-2xl font-bold text-slate-900">
                        Rs. {{ number_format((float) $course->fee, 2) }}
                    </p>
                </div>

                <div class="rounded-xl border border-slate-200 bg-slate-50 p-5">
                    <p class="text-sm font-medium text-slate-500">
                        Difficulty Level
                    </p>

                    <p class="mt-3 text-2xl font-bold text-slate-900">
                        {{ $course->difficulty }}
                    </p>
                </div>

            </div>

            <!-- Description -->
            <div class="mt-8 border-t border-slate-200 pt-7">

                <h4 class="text-lg font-bold text-slate-900">
                    Course Description
                </h4>

                <p class="mt-3 whitespace-pre-line text-sm leading-7 text-slate-600">
                    {{ $course->description ?: 'No description has been provided for this course.' }}
                </p>

            </div>

            <!-- Additional Information -->
            <div class="mt-8 border-t border-slate-200 pt-7">

                <h4 class="text-lg font-bold text-slate-900">
                    Additional Information
                </h4>

                <div class="mt-4 grid grid-cols-1 gap-5 sm:grid-cols-2">

                    <div>
                        <p class="text-sm text-slate-500">Course ID</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            #{{ $course->id }}
                        </p>
                    </div>

                    <div>
                        <p class="text-sm text-slate-500">Availability</p>
                        <p class="mt-1 font-semibold text-slate-800">
                            {{ $course->is_active ? 'Available' : 'Not Available' }}
                        </p>
                    </div>

                </div>

            </div>

            <!-- Action Buttons -->
            <div class="mt-8 flex flex-col-reverse gap-3 border-t border-slate-200 pt-6 sm:flex-row sm:justify-end">

                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 transition hover:bg-slate-100">
                    Back to Courses
                </a>

                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-6 py-3 text-sm font-semibold text-white transition hover:bg-blue-700">
                    Edit Course
                </a>

            </div>

        </div>

    </div>

</div>

@endsection
