@extends('layouts.app')

@section('title', 'Edit Course')

@section('content')
    <div class="w-full max-w-2xl mx-auto">
        <h1 class="mb-6 text-2xl font-bold text-gray-900">Edit Course</h1>

        @include('partials.errors')

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <form action="{{ route('courses.update', $course) }}" method="POST" class="space-y-4">
                @csrf
                @method('PUT')

                <div>
                    <label for="name" class="mb-1 block text-sm font-medium text-gray-700">Name</label>
                    <input
                        type="text"
                        id="name"
                        name="name"
                        value="{{ old('name', $course->name) }}"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >
                </div>

                <div>
                    <label for="description" class="mb-1 block text-sm font-medium text-gray-700">Description</label>
                    <textarea
                        id="description"
                        name="description"
                        rows="4"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >{{ old('description', $course->description) }}</textarea>
                </div>

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">
                    <div>
                        <label for="duration" class="mb-1 block text-sm font-medium text-gray-700">Duration (Weeks)</label>
                        <input
                            type="number"
                            id="duration"
                            name="duration"
                            value="{{ old('duration', $course->duration) }}"
                            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        >
                    </div>

                    <div>
                        <label for="fee" class="mb-1 block text-sm font-medium text-gray-700">Fee</label>
                        <input
                            type="number"
                            step="0.01"
                            id="fee"
                            name="fee"
                            value="{{ old('fee', $course->fee) }}"
                            class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                        >
                    </div>
                </div>

                <div>
                    <label for="difficulty" class="mb-1 block text-sm font-medium text-gray-700">Difficulty</label>
                    <select
                        id="difficulty"
                        name="difficulty"
                        class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                    >
                        @foreach(['Easy', 'Medium', 'Hard'] as $level)
                            <option value="{{ $level }}" {{ old('difficulty', $course->difficulty) === $level ? 'selected' : '' }}>
                                {{ $level }}
                            </option>
                        @endforeach
                    </select>
                </div>

                <div class="flex items-center gap-2">
                    <input type="hidden" name="is_active" value="0">
                    <input
                        type="checkbox"
                        id="is_active"
                        name="is_active"
                        value="1"
                        {{ old('is_active', $course->is_active) ? 'checked' : '' }}
                        class="h-4 w-4 rounded border-gray-300 text-blue-600 focus:ring-blue-500"
                    >
                    <label for="is_active" class="text-sm font-medium text-gray-700">Is Active</label>
                </div>

                <div class="mt-6 flex flex-col gap-3 sm:flex-row sm:justify-end">
                    <a href="{{ route('courses.index') }}"
                       class="inline-flex justify-center items-center rounded-md border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 hover:bg-gray-50">
                        Back to Courses
                    </a>
                    <button type="submit"
                            class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700 cursor-pointer">
                        Update Course
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection