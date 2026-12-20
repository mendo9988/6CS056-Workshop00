<x-layouts.app title="Courses">
    <h1>Courses</h1>
    <a href="{{ route('courses.create') }}" 
    class=
    "bg-[#0353a4] hover:bg-[#023e7d]
    text-white
    px-2 py-1
    rounded-md
    cursor-pointer
    ">Create Course</a>

        <!-- adding search part -->
         <div class="form-group">
            <label for="course-search">Search Courses</label>
            <input type="search" id="course-search" placeholder="Search by course name...">

         </div>
    <table>
        <thead>
            <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Duration</th>
                <th>Fee</th>
                <th>Difficulty</th>
                <th>Active</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody id="course-results">
            @forelse($courses as $course)
                <tr>
                    <td>{{ $course->id }}</td>
                    <td>{{ $course->name }}</td>
                    <td>{{ $course->duration }}</td>
                    <td>{{ number_format($course->fee, 2) }}</td>
                    <td>{{ $course->difficulty }}</td>
                    <td>{{ $course->is_active ? 'Yes' : 'No' }}</td>
                    <td>
                        <a href="{{ route('courses.show', $course) }}">View</a>
                        <a href="{{ route('courses.edit', $course) }}">Edit</a>
                        <x-delete-form :action="route('courses.destroy', $course)" />
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="6">No courses found</td>
                </tr>
            @endforelse
        </tbody>
    </table>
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
                ? `<td>
                        <span class="badge badge-active">${escapeHtml(course.user?.name || 'Unknown')}</span>
                        <div style="font-size: 0.78rem; color: var(--muted);">${escapeHtml(course.user?.email || '')}</div>
                   </td>`
                : '';

            return `
                <tr>
                    <td><span class="id-pill">#${course.id}</span></td>
                    <td><strong>${escapeHtml(course.name)}</strong></td>
                    ${ownerCell}
                    <td>${course.duration} ${weekLabel}</td>
                    <td>Rs. ${Number(course.fee).toFixed(2)}</td>
                    <td><span class="badge badge-${difficultyClass}">${escapeHtml(course.difficulty)}</span></td>
                    <td>${statusBadge}</td>
                    <td>
                        <div class="actions-group">
                            <a href="/courses/${course.id}" class="btn btn-secondary btn-sm">View</a>
                            <a href="/courses/${course.id}/edit" class="btn btn-secondary btn-sm">Edit</a>
                            <form action="/courses/${course.id}" method="POST" style="display:inline;" onsubmit="return confirm('Are you sure you want to delete this record?')">
                                <input type="hidden" name="_token" value="${csrfToken}" autocomplete="off">
                                <input type="hidden" name="_method" value="DELETE">
                                <button type="submit" class=
    "bg-[#0353a4] hover:bg-[#023e7d]
    text-white
    px-2 py-1
    rounded-md
    cursor-pointer
    ">Delete</button>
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
                    courseResults.innerHTML = `<tr><td colspan="${colSpan}">No courses found.</td></tr>`;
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
                courseResults.innerHTML = `<tr><td colspan="${colSpan}" style="color: #dc2626;">Failed to load courses. Please try again.</td></tr>`;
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

