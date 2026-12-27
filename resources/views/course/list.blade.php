@extends('layouts.app')

@section('title', 'Courses')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-500">Manage all training courses.</p>
            </div>
            <a href="{{ route('courses.create') }}"
               class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Create Course
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4">
                <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">
                    Search Courses
                </label>
                <input
                    type="search"
                    id="course-search"
                    placeholder="Search by course name..."
                    data-url="{{ route('courses.search') }}"
                    class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[700px] text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">ID</th>
                            <th class="px-4 py-3 font-medium">Name</th>
                            <th class="px-4 py-3 font-medium">Duration (Weeks)</th>
                            <th class="px-4 py-3 font-medium">Fee</th>
                            <th class="px-4 py-3 font-medium">Difficulty</th>
                            <th class="px-4 py-3 font-medium">Active</th>
                            <th class="px-4 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-100">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 text-gray-700">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $course->duration }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ number_format($course->fee, 2) }}</td>
                                <td class="px-4 py-3 text-gray-700">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 text-gray-700">
                                    <span class="inline-flex rounded-full px-2 py-1 text-xs font-medium {{ $course->is_active ? 'bg-green-100 text-green-700' : 'bg-gray-100 text-gray-600' }}">
                                        {{ $course->is_active ? 'Yes' : 'No' }}
                                    </span>
                                </td>
                                <td class="px-4 py-3 text-right whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="text-blue-600 hover:underline">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="ml-3 text-blue-600 hover:underline">Edit</a>
                                    <form action="{{ route('courses.destroy', $course) }}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="ml-3 text-red-600 hover:underline cursor-pointer">Delete</button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const searchInput = document.querySelector('#course-search');
    const courseResults = document.querySelector('#course-results');
    const searchUrl = searchInput.dataset.url;
    const appBaseUrl = "{{ rtrim(url('/'), '/') }}";

    let searchTimeout;
    let searchController = null;

    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function searchCourses(search) {
        if (searchController) {
            searchController.abort();
        }
        searchController = new AbortController();

        const params = new URLSearchParams({ search: search });

        try {
            const response = await fetch(`${searchUrl}?${params}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: searchController.signal,
            });

            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const courses = await response.json();

            if (courses.length === 0) {
                courseResults.innerHTML = `
                    <tr>
                        <td colspan="7" class="px-4 py-6 text-center text-gray-500">No courses found.</td>
                    </tr>
                `;
                return;
            }

            courseResults.innerHTML = courses.map(buildTableRow).join('');
        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            courseResults.innerHTML = `
                <tr>
                    <td colspan="7" class="px-4 py-6 text-center text-red-600">Something went wrong while searching. Please try again.</td>
                </tr>
            `;
        }
    }

    searchInput.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(this.value.trim());
        }, 300);
    });

    function buildTableRow(course) {
        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        const fee = Number(course.fee).toLocaleString('en-US', {
            minimumFractionDigits: 2,
            maximumFractionDigits: 2,
        });
        const activeBadge = course.is_active
            ? `<span class="inline-flex rounded-full bg-green-100 px-2 py-1 text-xs font-medium text-green-700">Yes</span>`
            : `<span class="inline-flex rounded-full bg-gray-100 px-2 py-1 text-xs font-medium text-gray-600">No</span>`;

        return `
            <tr class="hover:bg-gray-50">
                <td class="px-4 py-3 text-gray-700">${course.id}</td>
                <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(course.name)}</td>
                <td class="px-4 py-3 text-gray-700">${escapeHtml(course.duration)}</td>
                <td class="px-4 py-3 text-gray-700">${fee}</td>
                <td class="px-4 py-3 text-gray-700">${escapeHtml(course.difficulty)}</td>
                <td class="px-4 py-3 text-gray-700">${activeBadge}</td>
                <td class="px-4 py-3 text-right whitespace-nowrap">
                    <a href="${appBaseUrl}/courses/${course.id}" class="text-blue-600 hover:underline">View</a>
                    <a href="${appBaseUrl}/courses/${course.id}/edit" class="ml-3 text-blue-600 hover:underline">Edit</a>
                    <form action="${appBaseUrl}/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                        <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                        <input type="hidden" name="_method" value="DELETE">
                        <button type="submit" class="ml-3 text-red-600 hover:underline cursor-pointer">Delete</button>
                    </form>
                </td>
            </tr>
        `;
    }
</script>
@endpush