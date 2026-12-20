<x-layouts.app title="Course Details" :narrow="true">
    <div 
     class="text-xl space-y-4">
    <div class="page-header">
        <div>
            <h1 class="page-title">{{ $course->name }}</h1>
            <p class="page-subtitle">Course Record #{{ $course->id }}</p>
        </div>
        <div class="actions-group">
            <a href="{{ route('courses.index') }}" class="btn btn-secondary">&larr; Back</a>
            <a href="{{ route('courses.edit', $course) }}" class="btn btn-primary">Edit Course</a>
        </div>
    </div>

    <x-alert />


            <div class="">
                <div class="">
                    <h1 >Course ID</h1>
                    <p >#{{ $course->id }}</p>
                </div>

                <div class="">
                    <div class="">Status</div>
                    <div class="">
                        @if($course->is_active)
                            <span class="badge badge-active">Active</span>
                        @else
                            <span class="badge badge-inactive">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Duration</div>
                    <div class="detail-value">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Course Fee</div>
                    <div class="detail-value">Rs. {{ number_format($course->fee, 2) }}</div>
                </div>

                <div class="detail-item">
                    <div class="detail-label">Difficulty Level</div>
                    <div class="detail-value">
                        <span class="badge badge-{{ strtolower($course->difficulty) }}">
                            {{ $course->difficulty }}
                        </span>
                    </div>
                </div>

                <div class="detail-item full-width">
                    <div class="detail-label">Description</div>
                    <div class="detail-value">{{ $course->description ?? 'No description provided.' }}</div>
                </div>
          
        </div>
    </div>
</x-layouts.app>