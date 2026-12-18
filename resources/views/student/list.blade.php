<x-layouts.app title="Students">
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div><h1 class="text-2xl font-bold text-gray-900">Students</h1><p class="mt-1 text-sm text-gray-600">Browse and manage enrolled students.</p></div>
            <a href="{{ route('students.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Student</a>
        </div>
        <div class="max-w-md">
            <label for="student-search" class="mb-1 block text-sm font-medium text-gray-700">Search Students</label>
            <input type="search" id="student-search" placeholder="Search students..." class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>
        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[600px] text-sm">
                    <thead class="bg-gray-100 text-left text-gray-700">
                        <tr><th class="px-4 py-3 font-semibold">ID</th><th class="px-4 py-3 font-semibold">Name</th><th class="px-4 py-3 font-semibold">Email</th><th class="px-4 py-3 font-semibold">Phone</th><th class="px-4 py-3 font-semibold">Date of Birth</th><th class="px-4 py-3 font-semibold">Actions</th></tr>
                    </thead>
                    <tbody id="student-table-body" class="divide-y divide-gray-200"></tbody>
                </table>
            </div>
        </div>
        <div id="student-pagination" class="flex items-center justify-between gap-3">
            <button type="button" id="student-previous" disabled class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 disabled:cursor-not-allowed disabled:opacity-50">Previous</button>
            <span id="student-page" class="text-sm text-gray-600">Page 1</span>
            <button type="button" id="student-next" class="rounded-md border border-gray-300 px-3 py-2 text-sm font-medium text-gray-700 disabled:cursor-not-allowed disabled:opacity-50">Next</button>
        </div>
    </div>

    <script>
        let currentStudentPage = 1;
        let lastStudentPage = 1;
        let studentController = null;
        let studentSearchTimeout;

        function escapeHtml(value) { const element = document.createElement('span'); element.textContent = value ?? ''; return element.innerHTML; }
        async function loadStudents(page = 1) {
            if (studentController) studentController.abort();
            studentController = new AbortController();
            const search = document.querySelector('#student-search').value;
            const params = new URLSearchParams({ page });
            if (search) params.set('search', search);
            try {
                const response = await fetch(`{{ route('students.data') }}?${params}`, { signal: studentController.signal });
                if (!response.ok) throw new Error(`Student request failed with status ${response.status}`);
                const data = await response.json();
                document.querySelector('#student-table-body').innerHTML = renderStudents(data);
                currentStudentPage = data.current_page;
                lastStudentPage = data.last_page;
                updateStudentPagination(currentStudentPage, lastStudentPage);
            } catch (error) {
                if (error.name === 'AbortError') return;
                document.querySelector('#student-table-body').innerHTML = '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">Unable to load students. Please try again.</td></tr>';
            }
        }
        function renderStudents(data) {
            if (data.students.length === 0) return '<tr><td colspan="6" class="px-4 py-6 text-center text-gray-500">No students found.</td></tr>';
            return data.students.map(student => `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.id)}</td>
                    <td class="px-4 py-3 font-medium whitespace-nowrap">${escapeHtml(student.name)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.email)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.phone)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(student.date_of_birth)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/students/${student.id}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/students/${student.id}/edit" class="ml-2 font-medium text-blue-600 hover:text-blue-800">Edit</a>
                    </td>
                </tr>`).join('');
        }
        function updateStudentPagination(currentPage, lastPage) {
            const previousButton = document.querySelector('#student-previous');
            const nextButton = document.querySelector('#student-next');
            document.querySelector('#student-page').textContent = `Page ${currentPage}`;
            previousButton.disabled = currentPage === 1;
            nextButton.disabled = currentPage === lastPage;
        }
        document.addEventListener('DOMContentLoaded', function () {
            loadStudents(1);
            document.querySelector('#student-next').addEventListener('click', function () { if (currentStudentPage < lastStudentPage) loadStudents(currentStudentPage + 1); });
            document.querySelector('#student-previous').addEventListener('click', function () { if (currentStudentPage > 1) loadStudents(currentStudentPage - 1); });
            document.querySelector('#student-search').addEventListener('input', function () { clearTimeout(studentSearchTimeout); studentSearchTimeout = setTimeout(() => loadStudents(1), 300); });
        });
    </script>
</x-layouts.app>
