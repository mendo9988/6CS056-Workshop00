<x-layouts.app title="Courses">
    <h1 class="text-5xl text-shadow-lg font-bold text-center">Courses</h1>
    <a href="{{ route('courses.create') }}" class=" text-center
                 mt-4
                bg-[#64B37C]
                py-1 px-2
                rounded-md
                hover:bg-[#457A4C]
            cursor-pointer
    ">Create Course</a>

    <!-- adding search part -->
    <div class="py-2 w-full">
        <label for="course-search">Search Courses</label>
        <input type="search" id="course-search" placeholder="Search by course name..."
        class="border-1 rounded-md border-gray-400 px-2
        ">

    </div>
    <div class="overflow-x-auto bg-[#F5F5F0] rounded-lg border">
    <table class="border-separate border-spacing-2 border border-gray-400 dark:border-black-500 w-full min-w-[10pc] text-left text-sm 
    font-medium font-semibold whitespace-nowrap hover:bg-gray-59">
        <thead>
            <tr>
                <th class="border border-gray-300 dark:border-gray-600">ID</th>
                <th class="border border-gray-300 dark:border-gray-600">Name</th>
                <th class="border border-gray-300 dark:border-gray-600">Duration</th>
                <th class="border border-gray-300 dark:border-gray-600">Fee</th>
                <th class="border border-gray-300 dark:border-gray-600">Difficulty</th>
                <th class="border border-gray-300 dark:border-gray-600">Active</th>
                <th class="border border-gray-300 dark:border-gray-600">Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td class="border border-gray-300 dark:border-gray-700">{{ $course->id }}</td>
                    <td class="border border-gray-300 dark:border-gray-700">{{ $course->name }}</td>
                    <td class="border border-gray-300 dark:border-gray-700">{{ $course->duration }}</td>
                    <td class="border border-gray-300 dark:border-gray-700">{{ number_format($course->fee, 2) }}</td>
                    <td class="border border-gray-300 dark:border-gray-700">{{ $course->difficulty }}</td>
                    <td class="border border-gray-300 dark:border-gray-700">{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td class="border border-gray-300 dark:border-gray-700">
                        <a class=" text-center
                     mt-4
                    bg-[#9CB687]
                    py-1 px-2
                    rounded-md
                    hover:bg-[#7B9268]
                cursor-pointer" href="{{ route('courses.show', $course) }}">View</a>
                        <a class=" text-center
                     mt-4
                    bg-[#9CB687]
                    py-1 px-2
                    rounded-md
                    hover:bg-[#7B9268]
                cursor-pointer" href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6" class="border border-gray-300 dark:border-gray-700">No courses found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
    </div>
    <script>
        const searchInput = document.querySelector('#course-search');
        const courseResults = document.querySelector('#course-results');
        const isAdminUser = @json(auth()->user()->role === 'admin');
        let searchTimeout = null;
        let courseAbortController = null;

        function escapeHtml(value) {
            return String(value ?? '')
                .replace(/&/g, '&amp;')
                .replace(/</g, '&lt;')
                .replace(/>/g, '&gt;')
                .replace(/"/g, '&quot;');
        }

        function buildTableRow(course, isAdmin) {
            const csrfToken = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '';
            const weekLabel = Number(course.duration) === 1 ? 'week' : 'weeks';
            const difficultyClass = String(course.difficulty || '').toLowerCase();
            const statusBadge = course.is_active
                ? '<span class="badge badge-active">Active</span>'
                : '<span class="badge badge-inactive">Inactive</span>';

            const ownerCell = isAdmin
                ? `<td class="border border-gray-300 dark:border-gray-700">
                        <span class="badge badge-active">${escapeHtml(course.user?.name || 'Unknown')}</span>
                        <div style="font-size: 0.78rem; color: var(--muted);">${escapeHtml(course.user?.email || '')}</div>
                   </td>`
                : '';

            return `
                <tr>
                    <td class="border border-gray-300 dark:border-gray-700"><span class="id-pill">#${course.id}</span></td>
                    <td class="border border-gray-300 dark:border-gray-700"><strong>${escapeHtml(course.name)}</strong></td>
                    ${ownerCell}
                    <td class="border border-gray-300 dark:border-gray-700">${course.duration} ${weekLabel}</td>
                    <td class="border border-gray-300 dark:border-gray-700">Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td class="border border-gray-300 dark:border-gray-700"><span class="badge badge-${difficultyClass}">${escapeHtml(course.difficulty)}</span></td>
                    <td class="border border-gray-300 dark:border-gray-700">${statusBadge}</td>
                    <td class="border border-gray-300 dark:border-gray-700">
                        <div class="actions-group">
                            <a href="/courses/${course.id}">
                            View
                            </a>
                            <a href="/courses/${course.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="/courses/${course.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
            `;
        }

        async function searchCourses(search) {
            if (courseAbortController) {
                console.log('[Course Search] Aborting previous in-flight request');
                courseAbortController.abort();
            }
            courseAbortController = new AbortController();

            const params = new URLSearchParams({ search });
            const url = `/courses/search?${params.toString()}`;
            console.log('[Course Search] Fetching:', url);

            try {
                const response = await fetch(url, {
                    headers: { 'Accept': 'application/json' },
                    signal: courseAbortController.signal,
                });

                if (!response.ok) {
                    throw new Error(`HTTP error! Status: ${response.status}`);
                }

                const data = await response.json();
                console.log('[Course Search] Response:', data);

                const colSpan = data.is_admin ? 8 : 7;

                if (!data.courses || data.courses.length === 0) {
                    courseResults.innerHTML = `<tr><td colspan="${colSpan}" class="border border-gray-300 dark:border-gray-700">No courses found.</td></tr>`;
                    return;
                }

                courseResults.innerHTML = data.courses
                    .map(course => buildTableRow(course, data.is_admin))
                    .join('');
            } catch (error) {
                if (error.name === 'AbortError') {
                    console.log('[Course Search] Request aborted');
                    return;
                }
                console.error('[Course Search] Error:', error);
                const colSpan = isAdminUser ? 8 : 7;
                courseResults.innerHTML = `<tr><td colspan="${colSpan}" class="border border-gray-300 dark:border-gray-700" style="color: #dc2626;">Failed to load courses. Please try again.</td></tr>`;
            }
        }

        searchInput.addEventListener('input', function () {
            clearTimeout(searchTimeout);
            const term = this.value;
            searchTimeout = setTimeout(() => {
                searchCourses(term);
            }, 350);
        });
    </script>
</x-layouts.app>