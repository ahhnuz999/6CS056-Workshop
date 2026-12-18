<x-layouts.app title="Courses">
    <div class="space-y-5">
        <div class="flex flex-col gap-3 sm:flex-row sm:items-end sm:justify-between">
            <div>
                <h1 class="text-2xl font-bold text-gray-900">Courses</h1>
                <p class="mt-1 text-sm text-gray-600">Browse and manage training courses.</p>
            </div>
            <a href="{{ route('courses.create') }}" class="rounded-md bg-blue-600 px-4 py-2 text-center text-sm font-medium text-white hover:bg-blue-700">Create Course</a>
        </div>

        <div class="max-w-md">
            <label for="course-search" class="mb-1 block text-sm font-medium text-gray-700">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name..." class="block w-full rounded-md border border-gray-300 bg-white px-3 py-2 shadow-sm focus:border-blue-500 focus:outline-none focus:ring-2 focus:ring-blue-500">
        </div>

        <div class="overflow-hidden rounded-lg border border-gray-200 bg-white">
            <div class="overflow-x-auto">
                <table class="w-full min-w-[800px] text-sm">
                    <thead class="bg-gray-100 text-left text-gray-700">
                        <tr>
                            <th class="px-4 py-3 font-semibold">ID</th>
                            <th class="px-4 py-3 font-semibold">Name</th>
                            <th class="px-4 py-3 font-semibold">Description</th>
                            <th class="px-4 py-3 font-semibold">Duration</th>
                            <th class="px-4 py-3 font-semibold">Fee</th>
                            <th class="px-4 py-3 font-semibold">Difficulty</th>
                            <th class="px-4 py-3 font-semibold">Active</th>
                            <th class="px-4 py-3 font-semibold">Action</th>
                        </tr>
                    </thead>
                    <tbody id="course-results" class="divide-y divide-gray-200">
                        @forelse($courses as $course)
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->id }}</td>
                                <td class="px-4 py-3 font-medium whitespace-nowrap">{{ $course->name }}</td>
                                <td class="px-4 py-3">{{ $course->description }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->duration }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->fee }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->difficulty }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">{{ $course->is_active }}</td>
                                <td class="px-4 py-3 whitespace-nowrap">
                                    <a href="{{ route('courses.show', $course) }}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                                    <a href="{{ route('courses.edit', $course) }}" class="ml-2 font-medium text-blue-600 hover:text-blue-800">Edit</a>
                                    <x-delete-form :action="route('courses.destroy', $course)" />
                                </td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No Courses Found.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        let searchTimeout;
        let courseController = null;

        function escapeHtml(value) {
            const element = document.createElement('span');
            element.textContent = value ?? '';
            return element.innerHTML;
        }

        async function searchCourses(search) {
            if (courseController) courseController.abort();
            courseController = new AbortController();
            const params = new URLSearchParams({ search });
            try {
                const response = await fetch(`{{ route('courses.search') }}?${params}`, { signal: courseController.signal });
                if (!response.ok) throw new Error(`Search failed with status ${response.status}`);
                const courses = await response.json();
                courseResults.innerHTML = courses.length
                    ? courses.map(buildTableRow).join('')
                    : '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">No courses found.</td></tr>';
            } catch (error) {
                if (error.name === 'AbortError') return;
                courseResults.innerHTML = '<tr><td colspan="8" class="px-4 py-6 text-center text-gray-500">Unable to load courses. Please try again.</td></tr>';
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(() => searchCourses(this.value), 300);
        });

        function buildTableRow(course) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content');
            return `
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.id)}</td>
                    <td class="px-4 py-3 font-medium whitespace-nowrap">${escapeHtml(course.name)}</td>
                    <td class="px-4 py-3">${escapeHtml(course.description)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.duration)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${escapeHtml(course.difficulty)}</td>
                    <td class="px-4 py-3 whitespace-nowrap">${course.is_active ? '1' : '0'}</td>
                    <td class="px-4 py-3 whitespace-nowrap">
                        <a href="/courses/${course.id}" class="font-medium text-blue-600 hover:text-blue-800">View</a>
                        <a href="/courses/${course.id}/edit" class="ml-2 font-medium text-blue-600 hover:text-blue-800">Edit</a>
                        <form action="/courses/${course.id}" method="POST" class="inline" onsubmit="return confirm('Are you sure you want to delete this record?')">
                            <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                            <input type="hidden" name="_method" value="DELETE">
                            <button type="submit" class="cursor-pointer rounded-md bg-red-600 px-3 py-1.5 text-sm font-medium text-white hover:bg-red-700">Delete</button>
                        </form>
                    </td>
                </tr>`;
        }
    </script>
</x-layouts.app>
