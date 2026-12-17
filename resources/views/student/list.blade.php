
@extends('components.layouts.app')

@section('title', 'Students - Training Institute')

@section('content')

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Students</h1>
        <p class="mt-2 text-sm text-gray-600">
            Manage and view registered students.
        </p>
    </div>

    <a href="/students/create"
       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm transition hover:bg-blue-700">
        + Create Student
    </a>
</div>

@if(session('success'))
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>
@endif

<div class="mb-6 rounded-xl border border-gray-200 bg-white p-4 shadow-sm">
    <label for="student-search" class="mb-2 block text-sm font-medium text-gray-700">
        Search Students
    </label>

    <input
        type="text"
        id="student-search"
        placeholder="Search by student name or email..."
        class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm shadow-sm outline-none transition focus:border-blue-500 focus:ring-2 focus:ring-blue-200"
    >
</div>

<div class="overflow-hidden rounded-xl border border-gray-200 bg-white shadow-sm">
    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] divide-y divide-gray-200 text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-6 py-4 font-semibold">ID</th>
                    <th class="px-6 py-4 font-semibold">Name</th>
                    <th class="px-6 py-4 font-semibold">Email</th>
                    <th class="px-6 py-4 font-semibold">Phone</th>
                    <th class="px-6 py-4 text-right font-semibold">Actions</th>
                </tr>
            </thead>

            <tbody id="student-table-body" class="divide-y divide-gray-100 text-gray-700">
            </tbody>
        </table>
    </div>
</div>

<div class="mt-6 flex flex-col items-center justify-between gap-4 sm:flex-row">
    <p id="page-info" class="text-sm font-medium text-gray-600">
        Page 1 of 1
    </p>

    <div class="flex gap-3">
        <button
            id="previous-page"
            disabled
            class="rounded-lg border border-gray-300 bg-white px-4 py-2 text-sm font-medium text-gray-700 transition hover:bg-gray-50 disabled:cursor-not-allowed disabled:opacity-40">
            Previous
        </button>

        <button
            id="next-page"
            disabled
            class="rounded-lg bg-blue-600 px-4 py-2 text-sm font-medium text-white transition hover:bg-blue-700 disabled:cursor-not-allowed disabled:opacity-40">
            Next
        </button>
    </div>
</div>

<script>
    const studentSearch = document.getElementById('student-search');
    const studentTableBody = document.getElementById('student-table-body');

    const previousPageButton = document.getElementById('previous-page');
    const nextPageButton = document.getElementById('next-page');
    const pageInfo = document.getElementById('page-info');

    let currentStudentPage = 1;
    let lastStudentPage = 1;
    let studentController = null;
    let searchTimeout = null;

    async function loadStudents() {
        if (studentController) {
            studentController.abort();
        }

        studentController = new AbortController();

        try {
            const params = new URLSearchParams({
                search: studentSearch.value,
                page: currentStudentPage
            });

            const response = await fetch(
                `{{ route('students.data') }}?${params}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: studentController.signal
                }
            );

            if (!response.ok) {
                throw new Error(`Request failed: ${response.status}`);
            }

            const data = await response.json();

            renderStudents(data);
            updateStudentPagination(
                data.current_page,
                data.last_page
            );

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('Student loading failed:', error);

            studentTableBody.innerHTML =
                '<tr><td colspan="5" class="px-6 py-8 text-center text-red-600">Unable to load students. Please try again.</td></tr>';
        }
    }

    function renderStudents(data) {
        studentTableBody.innerHTML = '';

        if (data.students.length === 0) {
            studentTableBody.innerHTML =
                '<tr><td colspan="5" class="px-6 py-8 text-center text-gray-500">No students found.</td></tr>';
            return;
        }

        data.students.forEach(student => {
            const row = document.createElement('tr');

            row.className = 'transition hover:bg-gray-50';

            row.innerHTML = `
                <td class="px-6 py-4">${student.id}</td>
                <td class="px-6 py-4 font-medium text-gray-900">${escapeHtml(student.name)}</td>
                <td class="px-6 py-4">${escapeHtml(student.email)}</td>
                <td class="px-6 py-4">${escapeHtml(student.phone)}</td>
                <td class="px-6 py-4 text-right whitespace-nowrap">
                    <a href="/students/${student.id}" class="mr-3 font-medium text-blue-600 hover:text-blue-800">View</a>
                    <a href="/students/${student.id}/edit" class="mr-3 font-medium text-indigo-600 hover:text-indigo-800">Edit</a>
                    <form action="/students/${student.id}" method="POST" class="inline">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="font-medium text-red-600 hover:text-red-800">Delete</button>
                    </form>
                </td>
            `;

            studentTableBody.appendChild(row);
        });
    }

    function updateStudentPagination(currentPage, lastPage) {
        currentStudentPage = currentPage;
        lastStudentPage = lastPage;

        pageInfo.textContent =
            `Page ${currentStudentPage} of ${lastStudentPage}`;

        previousPageButton.disabled = currentStudentPage <= 1;
        nextPageButton.disabled = currentStudentPage >= lastStudentPage;
    }

    function escapeHtml(value) {
        return String(value ?? '').replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }

    studentSearch.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            currentStudentPage = 1;
            loadStudents();
        }, 300);
    });

    previousPageButton.addEventListener('click', function () {
        if (currentStudentPage > 1) {
            currentStudentPage--;
            loadStudents();
        }
    });

    nextPageButton.addEventListener('click', function () {
        if (currentStudentPage < lastStudentPage) {
            currentStudentPage++;
            loadStudents();
        }
    });

    // Load students when the page opens
    loadStudents();
</script>

@endsection
