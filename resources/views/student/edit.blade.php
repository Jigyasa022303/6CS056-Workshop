
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="max-w-3xl mx-auto">

    <!-- Page Heading -->
    <div class="mb-8">
        <a href="{{ route('students.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 mb-4">
            <span>&larr;</span> Back to Students
        </a>

        <h2 class="text-3xl font-bold tracking-tight text-slate-800">
            Edit Student
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            Update the student's information using the form below.
        </p>
    </div>

    <!-- Form Card -->
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        <div class="px-6 py-5 border-b border-slate-100 bg-slate-50">
            <h3 class="text-lg font-semibold text-slate-800">
                Student Information
            </h3>

            <p class="text-sm text-slate-500 mt-1">
                Editing record #{{ $student->id }}
            </p>
        </div>

        <form action="{{ route('students.update', $student) }}"
              method="POST"
              class="p-6 space-y-6">

            @csrf
            @method('PUT')

            <!-- Name and Email -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <x-form-input
                    name="name"
                    label="Full Name"
                    :value="$student->name"
                    placeholder="Enter full name"
                />

                <x-form-input
                    name="email"
                    label="Email Address"
                    type="email"
                    :value="$student->email"
                    placeholder="student@example.com"
                />

            </div>

            <!-- Phone and Date of Birth -->
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <x-form-input
                    name="phone"
                    label="Phone Number"
                    :value="$student->phone"
                    placeholder="Enter phone number"
                />

                <x-form-input
                    name="date_of_birth"
                    label="Date of Birth"
                    type="date"
                    :value="$student->date_of_birth?->format('Y-m-d')"
                />

            </div>

            <!-- Address -->
            <x-form-textarea
                name="address"
                label="Address"
                rows="4"
                :value="$student->address"
                placeholder="Enter student's address"
            />

            <!-- Buttons -->
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 pt-5 border-t border-slate-100">

                <a href="{{ route('students.index') }}"
                   class="inline-flex justify-center items-center rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Cancel
                </a>

                <button
                    type="submit"
                    class="inline-flex justify-center items-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                    Update Student
                </button>

            </div>

        </form>
    </div>

</div>

@endsection
