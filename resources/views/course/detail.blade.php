@extends('layouts.app')

@section('title', 'Course Details')

@section('content')
    <div class="max-w-4xl mx-auto space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Course Details</h1>
                <p class="mt-1 text-sm text-gray-500">Full information about this course.</p>
            </div>
            <div class="flex gap-2">
                <a href="{{ route('courses.index') }}"
                   class="inline-flex items-center justify-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 shadow-sm hover:bg-gray-50">
                    ← Back to Courses
                </a>
                <a href="{{ route('courses.edit', $course) }}"
                   class="inline-flex items-center justify-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white shadow-sm hover:bg-blue-700">
                    Edit Course
                </a>
            </div>
        </div>

        <div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
            {{-- Top banner --}}
            <div class="border-b border-gray-100 bg-gradient-to-r from-gray-900 to-gray-800 px-6 py-5 text-white flex flex-col gap-2 sm:flex-row sm:items-center sm:justify-between">
                <div>
                    <span class="text-xs font-semibold uppercase tracking-wider text-gray-300">Course #{{ $course->id }}</span>
                    <h2 class="mt-1 text-xl font-bold">{{ $course->name }}</h2>
                </div>
                <span class="inline-flex w-fit items-center rounded-full px-3 py-1 text-xs font-semibold {{ $course->is_active ? 'bg-green-500/20 text-green-300 border border-green-500/30' : 'bg-gray-500/20 text-gray-300 border border-gray-500/30' }}">
                    {{ $course->is_active ? '● Active' : '○ Inactive' }}
                </span>
            </div>

            {{-- Body --}}
            <div class="p-6">
                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Duration</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $course->duration ? $course->duration . ' weeks' : '—' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Fee</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $course->fee !== null ? number_format($course->fee, 2) : '—' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Difficulty</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $course->difficulty ?: '—' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Status</p>
                        <p class="mt-1 text-lg font-semibold text-gray-900">
                            {{ $course->is_active ? 'Active' : 'Inactive' }}
                        </p>
                    </div>

                    <div class="rounded-lg border border-gray-100 bg-gray-50 p-4 sm:col-span-2">
                        <p class="text-xs font-medium uppercase tracking-wide text-gray-500">Description</p>
                        <p class="mt-2 text-sm leading-relaxed text-gray-800">
                            {{ $course->description ?: 'No description provided for this course.' }}
                        </p>
                    </div>
                </div>

                <div class="mt-6 flex flex-col-reverse gap-3 border-t border-gray-100 pt-4 sm:flex-row sm:justify-end">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Back to Courses
                    </a>
                    <a href="{{ route('courses.edit', $course) }}"
                       class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                        Edit Course
                    </a>
                </div>
            </div>
        </div>
    </div>
@endsection