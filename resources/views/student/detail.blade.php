
@extends('layouts.app')

@section('title', 'Student Details')

@section('content')

<div class="max-w-4xl mx-auto">

    {{-- Page heading --}}
    <div class="mb-8">
        <a href="{{ route('students.index') }}"
           class="inline-flex items-center gap-2 text-sm font-medium text-slate-500 hover:text-blue-600 mb-4">
            <span>&larr;</span> Back to Students
        </a>

        <h2 class="text-3xl font-bold tracking-tight text-slate-800">
            Student Details
        </h2>

        <p class="mt-2 text-sm text-slate-500">
            View the complete information for this student.
        </p>
    </div>

    {{-- Student profile card --}}
    <div class="bg-white rounded-2xl border border-slate-200 shadow-sm overflow-hidden">

        {{-- Profile header --}}
        <div class="bg-slate-50 border-b border-slate-200 px-6 py-8">

            <div class="flex flex-col sm:flex-row sm:items-center gap-5">

                <div class="w-20 h-20 rounded-2xl bg-blue-100 text-blue-700 flex items-center justify-center text-3xl font-bold shadow-sm">
                    {{ strtoupper(substr($student->name, 0, 1)) }}
                </div>

                <div>
                    <h3 class="text-2xl font-bold text-slate-800">
                        {{ $student->name }}
                    </h3>

                    <p class="text-sm text-slate-500 mt-1">
                        {{ $student->email }}
                    </p>

                    <span class="inline-flex items-center mt-3 rounded-full bg-blue-100 px-3 py-1 text-xs font-semibold text-blue-700">
                        Student ID: #{{ $student->id }}
                    </span>
                </div>

            </div>
        </div>

        {{-- Student information --}}
        <div class="p-6 sm:p-8">

            <h4 class="text-lg font-semibold text-slate-800 mb-6">
                Personal Information
            </h4>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-6">

                {{-- Phone --}}
                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Phone Number
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-800">
                        {{ $student->phone ?? 'Not provided' }}
                    </p>
                </div>

                {{-- Date of birth --}}
                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Date of Birth
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-800">
                        {{ $student->date_of_birth
                            ? $student->date_of_birth->format('Y-m-d')
                            : 'Not provided' }}
                    </p>
                </div>

                {{-- Age --}}
                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Age
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-800">
                        {{ $student->age ?? 'Not available' }}
                    </p>
                </div>

                {{-- Address --}}
                <div class="rounded-xl border border-slate-200 p-5">
                    <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                        Address
                    </p>
                    <p class="mt-2 text-base font-semibold text-slate-800">
                        {{ $student->address ?? 'Not provided' }}
                    </p>
                </div>

            </div>

            {{-- Email information --}}
            <div class="mt-6 rounded-xl border border-slate-200 p-5">
                <p class="text-xs font-semibold uppercase tracking-wider text-slate-400">
                    Email Address
                </p>
                <p class="mt-2 text-base font-semibold text-slate-800 break-all">
                    {{ $student->email }}
                </p>
            </div>

            {{-- Action buttons --}}
            <div class="flex flex-col-reverse sm:flex-row sm:justify-end gap-3 mt-8 pt-6 border-t border-slate-100">

                <a href="{{ route('students.index') }}"
                   class="inline-flex justify-center items-center rounded-lg border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                    Back to Students
                </a>

                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex justify-center items-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition shadow-sm">
                    Edit Student
                </a>

            </div>

        </div>
    </div>

</div>

@endsection
