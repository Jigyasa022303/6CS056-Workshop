
@extends('layouts.app')

@section('title', 'Register | Student Management System')

@section('content')
<div class="min-h-[70vh] flex items-center justify-center px-4 py-10">

    <div class="w-full max-w-lg">

        <div class="bg-white rounded-2xl shadow-xl border border-gray-100 overflow-hidden">

            <div class="bg-slate-900 px-8 py-8 text-center">
                <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-xl bg-blue-600 text-white text-2xl font-bold">
                    S
                </div>

                <h2 class="text-2xl font-bold text-white">
                    Create Your Account
                </h2>

                <p class="mt-2 text-sm text-slate-300">
                    Register to access the Student Management System
                </p>
            </div>

            <div class="px-8 py-8">

                <form method="POST" action="{{ route('register.submit') }}">
                    @csrf

                    <div class="mb-5">
                        <label for="name" class="mb-2 block text-sm font-semibold text-gray-700">
                            Full Name
                        </label>
                        <input
                            type="text"
                            name="name"
                            id="name"
                            value="{{ old('name') }}"
                            required
                            placeholder="Enter your full name"
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <div class="mb-5">
                        <label for="email" class="mb-2 block text-sm font-semibold text-gray-700">
                            Email Address
                        </label>
                        <input
                            type="email"
                            name="email"
                            id="email"
                            value="{{ old('email') }}"
                            required
                            placeholder="Enter your email address"
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <div class="mb-5">
                        <label for="password" class="mb-2 block text-sm font-semibold text-gray-700">
                            Password
                        </label>
                        <input
                            type="password"
                            name="password"
                            id="password"
                            required
                            placeholder="Create a password"
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <div class="mb-6">
                        <label for="password_confirmation" class="mb-2 block text-sm font-semibold text-gray-700">
                            Confirm Password
                        </label>
                        <input
                            type="password"
                            name="password_confirmation"
                            id="password_confirmation"
                            required
                            placeholder="Confirm your password"
                            class="w-full rounded-lg border border-gray-300 bg-gray-50 px-4 py-3 text-sm text-gray-800 outline-none transition focus:border-blue-500 focus:bg-white focus:ring-2 focus:ring-blue-100"
                        >
                    </div>

                    <button
                        type="submit"
                        class="w-full rounded-lg bg-blue-600 px-4 py-3 font-semibold text-white shadow-md transition hover:bg-blue-700 focus:outline-none focus:ring-4 focus:ring-blue-200"
                    >
                        Create Account
                    </button>

                </form>

                <div class="mt-7 border-t border-gray-100 pt-6 text-center">
                    <p class="text-sm text-gray-600">
                        Already have an account?
                        <a href="{{ route('login') }}" class="font-semibold text-blue-600 hover:text-blue-800 hover:underline">
                            Sign in here
                        </a>
                    </p>
                </div>

            </div>
        </div>

        <p class="mt-6 text-center text-xs text-gray-400">
            Secure Student Management System
        </p>

    </div>
</div>
@endsection
