
@extends('layouts.app')

@section('title', 'Create Course | Student Management System')

@section('content')

<div class="mx-auto max-w-4xl space-y-6">

    <!-- Page Heading -->
    <div>
        <p class="text-sm font-semibold uppercase tracking-wider text-blue-600">
            Academic Management
        </p>

        <h2 class="mt-1 text-3xl font-bold tracking-tight text-slate-900">
            Create New Course
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Add a new course and provide its academic information.
        </p>
    </div>

    <!-- Form Card -->
    <div class="overflow-hidden rounded-xl border border-slate-200 bg-white shadow-sm">

        <div class="border-b border-slate-200 bg-slate-50 px-6 py-5">
            <h3 class="text-lg font-bold text-slate-900">
                Course Information
            </h3>

            <p class="mt-1 text-sm text-slate-500">
                Enter the required details below.
            </p>
        </div>

        <form action="{{ route('courses.store') }}" method="POST" class="space-y-6 p-6">
            @csrf

            <!-- Course Name -->
            <div>
                <label for="name" class="mb-2 block text-sm font-semibold text-slate-700">
                    Course Name <span class="text-red-500">*</span>
                </label>

                <input
                    type="text"
                    name="name"
                    id="name"
                    value="{{ old('name') }}"
                    required
                    placeholder="Enter course name"
                    class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >

                @error('name')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Description -->
            <div>
                <label for="description" class="mb-2 block text-sm font-semibold text-slate-700">
                    Course Description
                </label>

                <textarea
                    name="description"
                    id="description"
                    rows="4"
                    placeholder="Write a short description of the course..."
                    class="w-full resize-y rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                >{{ old('description') }}</textarea>

                @error('description')
                    <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                @enderror
            </div>

            <!-- Duration and Fee -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <label for="duration" class="mb-2 block text-sm font-semibold text-slate-700">
                        Duration (Months) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="duration"
                        id="duration"
                        value="{{ old('duration') }}"
                        min="1"
                        required
                        placeholder="e.g. 6"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('duration')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="fee" class="mb-2 block text-sm font-semibold text-slate-700">
                        Course Fee (Rs.) <span class="text-red-500">*</span>
                    </label>

                    <input
                        type="number"
                        name="fee"
                        id="fee"
                        value="{{ old('fee') }}"
                        min="0"
                        step="0.01"
                        required
                        placeholder="e.g. 15000"
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition placeholder:text-slate-400 focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >

                    @error('fee')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

            </div>

            <!-- Difficulty and Status -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2">

                <div>
                    <label for="difficulty" class="mb-2 block text-sm font-semibold text-slate-700">
                        Difficulty Level <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="difficulty"
                        id="difficulty"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="">Select Difficulty</option>
                        <option value="Easy" {{ old('difficulty') == 'Easy' ? 'selected' : '' }}>Easy</option>
                        <option value="Medium" {{ old('difficulty') == 'Medium' ? 'selected' : '' }}>Medium</option>
                        <option value="Hard" {{ old('difficulty') == 'Hard' ? 'selected' : '' }}>Hard</option>
                    </select>

                    @error('difficulty')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <div>
                    <label for="is_active" class="mb-2 block text-sm font-semibold text-slate-700">
                        Course Status <span class="text-red-500">*</span>
                    </label>

                    <select
                        name="is_active"
                        id="is_active"
                        required
                        class="w-full rounded-lg border border-slate-300 bg-white px-4 py-3 text-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-100"
                    >
                        <option value="1" {{ old('is_active', '1') == '1' ? 'selected' : '' }}>Active</option>
                        <option value="0" {{ old('is_active') == '0' ? 'selected' : '' }}>Inactive</option>
                    </select>

                    @error('is_active')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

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
                    Save Course
                </button>

            </div>

        </form>

    </div>

</div>

@endsection
