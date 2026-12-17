
@extends('components.layouts.app')

@section('title', 'Courses - Training Institute')

@section('content')

<div class="mb-8 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
    <div>
        <h1 class="text-3xl font-bold text-gray-900">Courses</h1>
        <p class="mt-2 text-sm text-gray-600">
            Welcome, {{ auth()->user()->name }}! Manage your courses below.
        </p>
    </div>

    <a href="/courses/create"
       class="inline-flex items-center justify-center rounded-lg bg-blue-600 px-5 py-3 text-sm font-semibold text-white shadow-sm hover:bg-blue-700">
        + Create Course
    </a>
</div>

@if(session('success'))
    <x-alert type="success">
        {{ session('success') }}
    </x-alert>
@endif

<div class="rounded-xl bg-white p-5 shadow-sm ring-1 ring-gray-200">

    <div class="mb-5">
        <label for="course-search" class="mb-2 block text-sm font-medium text-gray-700">
            Search Courses
        </label>

        <input
            type="text"
            id="course-search"
            placeholder="Search by course name..."
            class="w-full rounded-lg border border-gray-300 px-4 py-3 text-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-200 sm:max-w-md"
        >
    </div>

    <div class="overflow-x-auto">
        <table class="w-full min-w-[700px] text-left text-sm">
            <thead class="bg-gray-50 text-xs uppercase tracking-wider text-gray-600">
                <tr>
                    <th class="px-4 py-3">ID</th>
                    <th class="px-4 py-3">Name</th>
                    <th class="px-4 py-3">Duration (Weeks)</th>
                    <th class="px-4 py-3">Fee</th>
                    <th class="px-4 py-3">Difficulty</th>
                    <th class="px-4 py-3">Status</th>
                    <th class="px-4 py-3">Actions</th>
                </tr>
            </thead>

            <tbody id="course-table-body" class="divide-y divide-gray-200 text-gray-700">
                @forelse($courses as $course)
                    <tr class="hover:bg-gray-50">
                        <td class="px-4 py-3">{{ $course->id }}</td>
                        <td class="px-4 py-3 font-medium text-gray-900">{{ $course->name }}</td>
                        <td class="px-4 py-3">{{ $course->duration }}</td>
                        <td class="px-4 py-3">${{ $course->fee }}</td>
                        <td class="px-4 py-3">{{ $course->difficulty }}</td>
                        <td class="px-4 py-3">{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                        <td class="px-4 py-3">
                            <div class="flex items-center gap-3">
                                <a href="/courses/{{ $course->id }}" class="font-medium text-blue-600 hover:underline">View</a>
                                <a href="/courses/{{ $course->id }}/edit" class="font-medium text-indigo-600 hover:underline">Edit</a>
                                <form action="/courses/{{ $course->id }}" method="POST">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                                </form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="7" class="px-4 py-8 text-center text-gray-500">
                            No courses found.
                        </td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
</div>

<script>
    const courseSearch = document.getElementById('course-search');
    const courseTableBody = document.getElementById('course-table-body');

    let searchTimeout = null;
    let courseController = null;

    courseSearch.addEventListener('input', function () {
        clearTimeout(searchTimeout);

        searchTimeout = setTimeout(() => {
            searchCourses(courseSearch.value);
        }, 300);
    });

    async function searchCourses(search) {
        if (courseController) {
            courseController.abort();
        }

        courseController = new AbortController();

        try {
            const response = await fetch(
                `{{ route('courses.search') }}?search=${encodeURIComponent(search)}`,
                {
                    headers: {
                        'Accept': 'application/json'
                    },
                    signal: courseController.signal
                }
            );

            if (!response.ok) {
                throw new Error(`Request failed: ${response.status}`);
            }

            const courses = await response.json();

            courseTableBody.innerHTML = '';

            if (courses.length === 0) {
                courseTableBody.innerHTML =
                    '<tr><td colspan="7" class="px-4 py-8 text-center text-gray-500">No courses found.</td></tr>';
                return;
            }

            courses.forEach(course => {
                const row = document.createElement('tr');
                row.className = 'border-b border-gray-200 hover:bg-gray-50';

                row.innerHTML = `
                    <td class="px-4 py-3">${course.id}</td>
                    <td class="px-4 py-3 font-medium">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3">${course.duration}</td>
                    <td class="px-4 py-3">$${course.fee}</td>
                    <td class="px-4 py-3">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3">${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td class="px-4 py-3">
                        <div class="flex items-center gap-3">
                            <a class="font-medium text-blue-600 hover:underline" href="/courses/${course.id}">View</a>
                            <a class="font-medium text-indigo-600 hover:underline" href="/courses/${course.id}/edit">Edit</a>
                            <form action="/courses/${course.id}" method="POST">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="font-medium text-red-600 hover:underline">Delete</button>
                            </form>
                        </div>
                    </td>
                `;

                courseTableBody.appendChild(row);
            });

        } catch (error) {
            if (error.name === 'AbortError') {
                return;
            }

            console.error('Course search failed:', error);

            courseTableBody.innerHTML =
                '<tr><td colspan="7" class="px-4 py-8 text-center text-red-600">Unable to load courses. Please try again.</td></tr>';
        }
    }

    function escapeHtml(value) {
        return String(value).replace(/[&<>"']/g, character => ({
            '&': '&amp;',
            '<': '&lt;',
            '>': '&gt;',
            '"': '&quot;',
            "'": '&#039;'
        })[character]);
    }
</script>

@endsection
