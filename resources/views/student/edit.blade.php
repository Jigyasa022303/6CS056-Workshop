
@extends('layouts.app')

@section('title', 'Edit Student')

@section('content')

<div class="max-w-3xl mx-auto">

    {{-- Page heading --}}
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

    {{-- Form card --}}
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

            {{-- Validation errors --}}
            @if ($errors->any())
                <div class="rounded-xl border border-red-200 bg-red-50 p-4">
                    <p class="font-semibold text-red-700 mb-2">
                        Please correct the following errors:
                    </p>
                    <ul class="list-disc list-inside text-sm text-red-600 space-y-1">
                        @foreach ($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            {{-- Name and email --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="name"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Full Name
                    </label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $student->name) }}"
                        placeholder="Enter full name"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                    >
                </div>

                <div>
                    <label for="email"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Email Address
                    </label>
                    <input
                        type="email"
                        id="email"
                        name="email"
                        value="{{ old('email', $student->email) }}"
                        placeholder="student@example.com"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                    >
                </div>

            </div>

            {{-- Phone and date of birth --}}
            <div class="grid grid-cols-1 md:grid-cols-2 gap-6">

                <div>
                    <label for="phone"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Phone Number
                    </label>
                    <input
                        type="text"
                        id="phone"
                        name="phone"
                        value="{{ old('phone', $student->phone) }}"
                        placeholder="Enter phone number"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                    >
                </div>

                <div>
                    <label for="date_of_birth"
                           class="block text-sm font-medium text-slate-700 mb-2">
                        Date of Birth
                    </label>
                    <input
                        type="date"
                        id="date_of_birth"
                        name="date_of_birth"
                        value="{{ old('date_of_birth', $student->date_of_birth?->format('Y-m-d')) }}"
                        class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none"
                    >
                </div>

            </div>

            {{-- Address --}}
            <div>
                <label for="address"
                       class="block text-sm font-medium text-slate-700 mb-2">
                    Address
                </label>
                <textarea
                    id="address"
                    name="address"
                    rows="4"
                    placeholder="Enter student's address"
                    class="w-full rounded-lg border border-slate-300 px-4 py-3 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-100 outline-none resize-y"
                >{{ old('address', $student->address) }}</textarea>
            </div>

            {{-- Buttons --}}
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
