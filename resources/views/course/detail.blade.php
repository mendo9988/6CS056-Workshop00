<x-layouts.app title="Course Details" :narrow="true">
    <div 
     class="text-xl space-y-4">
    <div class="page-header">
        <div class="py-3">
            <h1 class="text-5xl text-shadow-lg font-bold text-center">{{ $course->name }}</h1>
            <p class="text-2xl text-shadow-sm font-semi-bold text-center">Course Record #{{ $course->id }}</p>
        </div>
        <div class="actions-group">
            <a href="{{ route('courses.index') }}" 
            class="text-center
                 mt-4
                bg-[#64B37C]
                py-1 px-2
                rounded-md
                hover:bg-[#457A4C]
            cursor-pointer
            ">&larr; Back</a>
            <a href="{{ route('courses.edit', $course) }}" 
            class="text-center
                 mt-4
                bg-[#64B37C]
                py-1 px-2
                rounded-md
                hover:bg-[#457A4C]
            cursor-pointer
            ">Edit Course</a>
        </div>
    </div>

    <x-alert />


            <div class="bg-[#F3F6F4] rounded-lg border flex flex-col
            grid grid-cols-1 md:grid-cols-2 gap-4
            shadow-sm text-gray-500">
                <div class="flex flex-row">
                    <h1 class="" >Course ID: </h1>
                    <p class="text-gray-900">{{ $course->id }}</p>
                </div>

                <div class="flex flex-row">
                    <div class="">Status: </div>
                    <div class="">
                        @if($course->is_active)
                            <span class="badge badge-active">Active</span>
                        @else
                            <span class="badge badge-inactive">Inactive</span>
                        @endif
                    </div>
                </div>

                <div class="flex flex-row">
                    <div class="">Duration: </div>
                    <div class="detail-value">{{ $course->duration }} {{ Str::plural('week', $course->duration) }}</div>
                </div>

                <div class="flex flex-row">
                    <div class="">Course Fee</div>
                    <div class="detail-value">Rs. {{ number_format($course->fee, 2) }}</div>
                </div>

                <div class="flex flex-row">
                    <div class="">Difficulty Level</div>
                    <div class="detail-value">
                        <span class="badge badge-{{ strtolower($course->difficulty) }}">
                            {{ $course->difficulty }}
                        </span>
                    </div>
                </div>

                <div class=" flex flex-row">
                    <div class="">Description</div>
                    <div class="detail-value">{{ $course->description ?? 'No description provided.' }}</div>
                </div>
          
        </div>
    </div>
</x-layouts.app>