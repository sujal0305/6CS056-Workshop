@extends('layouts.app')

@section('title', 'Students')

@section('content')
    <div class="space-y-6">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Students</h1>
                <p class="mt-1 text-sm text-gray-500">Manage all enrolled students.</p>
            </div>
            <a href="{{ route('students.create') }}"
               class="inline-flex justify-center items-center rounded-md bg-blue-600 px-4 py-2 text-sm font-medium text-white hover:bg-blue-700">
                Create Student
            </a>
        </div>

        <div class="rounded-lg border border-gray-200 bg-white p-4 shadow-sm sm:p-6">
            <div class="mb-4">
                <input
                    type="search"
                    id="student-search"
                    placeholder="Search students..."
                    data-url="{{ route('students.data') }}"
                    class="block w-full max-w-md rounded-md border border-gray-300 bg-white px-3 py-2 text-sm focus:border-blue-500 focus:ring-2 focus:ring-blue-200 focus:outline-none"
                >
            </div>

            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-left text-sm">
                    <thead class="bg-gray-50 text-gray-600">
                        <tr>
                            <th class="px-4 py-3 font-medium">ID</th>
                            <th class="px-4 py-3 font-medium">Name</th>
                            <th class="px-4 py-3 font-medium">Email</th>
                            <th class="px-4 py-3 font-medium">Phone</th>
                            <th class="px-4 py-3 font-medium text-right">Actions</th>
                        </tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-100">
                        {{-- Students will be loaded using Fetch API --}}
                    </tbody>
                </table>
            </div>

            <div id="student-pagination" class="mt-4 flex items-center justify-between border-t border-gray-100 pt-4">
                <button
                    type="button"
                    id="student-previous"
                    disabled
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                >
                    Previous
                </button>
                <span id="student-page" class="text-sm text-gray-600">Page 1</span>
                <button
                    type="button"
                    id="student-next"
                    class="rounded-md border border-gray-300 bg-white px-3 py-1.5 text-sm font-medium text-gray-700 hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-50 cursor-pointer"
                >
                    Next
                </button>
            </div>
        </div>
    </div>
@endsection

@push('scripts')
<script>
    const studentSearch = document.querySelector('#student-search');
    const studentTableBody = document.querySelector('#student-table-body');
    const studentDataUrl = studentSearch.dataset.url;
    const appBaseUrl = "{{ rtrim(url('/'), '/') }}";

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let studentSearchTimeout;

    // Prevents student data from being interpreted as HTML
    function escapeHtml(value) {
        const div = document.createElement('div');
        div.textContent = value ?? '';
        return div.innerHTML;
    }

    async function loadStudents(page = 1) {
        // Abort the previous request if it is still running
        if (studentController) {
            studentController.abort();
        }
        studentController = new AbortController();

        // Get the current search value and build the URL
        const search = studentSearch.value.trim();
        const params = new URLSearchParams({ search: search, page: page });

        try {
            const response = await fetch(`${studentDataUrl}?${params}`, {
                headers: {
                    Accept: 'application/json',
                    'X-Requested-With': 'XMLHttpRequest',
                },
                signal: studentController.signal,
            });

            // fetch does not throw on 4xx/5xx, so check manually
            if (!response.ok) {
                throw new Error(`Server responded with ${response.status}`);
            }

            const data = await response.json();

            studentTableBody.innerHTML = renderStudents(data);

            // Update the pagination state
            currentStudentPage = data.current_page;
            lastStudentPage = data.last_page;
            updateStudentPagination(currentStudentPage, lastStudentPage);
        } catch (error) {
            // A cancelled request is expected, not a real error
            if (error.name === 'AbortError') {
                return;
            }

            console.error(error);
            studentTableBody.innerHTML = `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-red-600">
                        Something went wrong while loading students. Please try again.
                    </td>
                </tr>
            `;
        }
    }

    function renderStudents(data) {
        if (data.students.length === 0) {
            return `
                <tr>
                    <td colspan="5" class="px-4 py-6 text-center text-gray-500">No students found.</td>
                </tr>
            `;
        }

        const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
        let studentTableRows = '';

        data.students.forEach(student => {
            studentTableRows += `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 text-gray-700">${student.id}</td>
                    <td class="px-4 py-3 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 text-gray-700">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 text-gray-700 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3 text-right whitespace-nowrap">
                        <a href="${appBaseUrl}/students/${student.id}" class="text-blue-600 hover:underline">View</a>
                        <a href="${appBaseUrl}/students/${student.id}/edit" class="ml-3 text-blue-600 hover:underline">Edit</a>
                        <form action="${appBaseUrl}/students/${student.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="ml-3 text-red-600 hover:underline cursor-pointer">Delete</button>
                        </form>
                    </td>
                </tr>
            `;
        });

        return studentTableRows;
    }

    function updateStudentPagination(currentStudentPage, lastStudentPage) {
        const previousButton = document.querySelector('#student-previous');
        const nextButton = document.querySelector('#student-next');
        const pageLabel = document.querySelector('#student-page');

        // Disable Previous on the first page
        previousButton.disabled = currentStudentPage === 1;

        // Disable Next on the last page
        nextButton.disabled = currentStudentPage >= lastStudentPage;

        // Display the current page
        pageLabel.textContent = `Page ${currentStudentPage}`;
    }

    // Load the first page on the initial page load
    document.addEventListener('DOMContentLoaded', function () {
        loadStudents(1);
    });

    // Next button
    document.querySelector('#student-next').addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            loadStudents(currentStudentPage + 1);
        }
    });

    // Previous button
    document.querySelector('#student-previous').addEventListener('click', function () {
        if (currentStudentPage > 1) {
            loadStudents(currentStudentPage - 1);
        }
    });

    // Debounced search, always starting from page 1
    studentSearch.addEventListener('input', function () {
        clearTimeout(studentSearchTimeout);

        studentSearchTimeout = setTimeout(() => {
            loadStudents(1);
        }, 300);
    });
</script>
@endpush