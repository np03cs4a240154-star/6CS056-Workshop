<!DOCTYPE html>
<html>
<head><title>Courses</title></head>
<body>
    <h1>Courses</h1>
    <p>Welcome, {{ auth()->user()->name }}!</p>
    <input
    type="text"
    id="course-search"
    placeholder="Search Courses..."
>

<form action="{{ route('logout') }}" method="POST">
    @csrf
    <button type="submit">Logout</button>
</form>
<br>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="/courses/create">Create Course</a>

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration (Weeks)</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Status</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-table-body">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>${{ $course->fee }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Active' : 'Inactive' }}</td>
                    <td>
                        <a href="/courses/{{ $course->id }}">View</a>
                        <a href="/courses/{{ $course->id }}/edit">Edit</a>
                        <form action="/courses/{{ $course->id }}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7">No courses found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>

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
                    '<tr><td colspan="7">No courses found.</td></tr>';
                return;
            }

            courses.forEach(course => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${course.id}</td>
                    <td>${escapeHtml(course.name)}</td>
                    <td>${course.duration}</td>
                    <td>$${course.fee}</td>
                    <td>${escapeHtml(course.difficulty)}</td>
                    <td>${course.is_active ? 'Active' : 'Inactive'}</td>
                    <td>
                        <a href="/courses/${course.id}">View</a>
                        <a href="/courses/${course.id}/edit">Edit</a>
                        <form action="/courses/${course.id}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
                        </form>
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
                '<tr><td colspan="7">Unable to load courses. Please try again.</td></tr>';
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

</body>
</html>