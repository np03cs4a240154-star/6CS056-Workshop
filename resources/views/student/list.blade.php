
<!DOCTYPE html>
<html>
<head>
    <title>Students</title>
</head>
<body>
    <h1>Students</h1>

    @if(session('success'))
        <p>{{ session('success') }}</p>
    @endif

    <a href="/students/create">Create Student</a>

    <br><br>

    <input
        type="text"
        id="student-search"
        placeholder="Search Students..."
    >

    <table border="1" cellpadding="10">
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Email</th>
                <th>Phone</th>
                <th>Actions</th>
            </tr>
        </thead>

        <tbody id="student-table-body">
        </tbody>
    </table>

    <br>

    <button id="previous-page" disabled>Previous</button>

    <span id="page-info">Page 1 of 1</span>

    <button id="next-page" disabled>Next</button>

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
                    '<tr><td colspan="5">Unable to load students. Please try again.</td></tr>';
            }
        }

        function renderStudents(data) {
            studentTableBody.innerHTML = '';

            if (data.students.length === 0) {
                studentTableBody.innerHTML =
                    '<tr><td colspan="5">No students found.</td></tr>';
                return;
            }

            data.students.forEach(student => {
                const row = document.createElement('tr');

                row.innerHTML = `
                    <td>${student.id}</td>
                    <td>${escapeHtml(student.name)}</td>
                    <td>${escapeHtml(student.email)}</td>
                    <td>${escapeHtml(student.phone)}</td>
                    <td>
                        <a href="/students/${student.id}">View</a>
                        <a href="/students/${student.id}/edit">Edit</a>
                        <form action="/students/${student.id}" method="POST" style="display:inline">
                            @csrf
                            @method('DELETE')
                            <button type="submit">Delete</button>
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
</body>
</html>
