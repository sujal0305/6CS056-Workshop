@extends('layouts.app')

@section('title', 'Student Details')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Student Details</h1>
                <p class="mt-1 text-sm text-gray-500">Profile and contact information.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('students.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    ← Back to Students
                </a>
                <a href="{{ route('students.edit', $student) }}"
                   class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
                    Edit Student
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            {{-- Top banner --}}
            <div class="border-b border-gray-100 bg-gradient-to-r from-gray-900 to-gray-800 px-6 py-5 text-white flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-300">Student #{{ $student->id }}</span>
                    <h2 class="mt-1 text-xl font-bold">{{ $student->name }}</h2>
                    <p class="text-sm text-gray-300">{{ $student->email ?: 'No email provided' }}</p>
                </div>
                <span class="inline-flex w-fit items-center rounded-full bg-blue-500/20 px-3 py-1 text-xs font-semibold text-blue-300 border border-blue-500/30">
                    Age: {{ $student->age ?? 'N/A' }}
                </span>
            </div>

            {{-- Body --}}
            <div class="p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Email Address</p>
                        <p class="mt-1 text-base font-semibold text-gray-900 break-all">
                            {{ $student->email ?: '—' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Phone Number</p>
                        <p class="mt-1 text-base font-semibold text-gray-900">
                            {{ $student->phone ?: '—' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Date of Birth</p>
                        <p class="mt-1 text-base font-semibold text-gray-900">
                            {{ $student->date_of_birth ? $student->date_of_birth->format('d M Y') : 'Not provided' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Age</p>
                        <p class="mt-1 text-base font-semibold text-gray-900">
                            {{ $student->age ?? 'Not available' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4 sm:col-span-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Address</p>
                        <p class="mt-2 text-sm leading-relaxed text-gray-800">
                            {{ $student->address ?: 'No address provided.' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-100 pt-4 sm:flex-row sm:justify-end">
                    <a href="{{ route('students.index') }}"
                       class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Back to Students
                    </a>
                    <a href="{{ route('students.edit', $student) }}"
                       class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Edit Student
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection