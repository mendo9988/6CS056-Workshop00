<x-layouts.app title="Edit Course" :narrow="true">
<div
class="">


<div class="page-header">
        <div class="text-center py-4">
            <h1 
            class="text-4xl 
            font-bold
            text-[#001845]">
            Edit Course</h1>
            <p class="text-3xl
            text-[#002855]">Update details for {{ $course->name }}.</p>
        </div>
        <a href="{{ route('courses.show', $course) }}" class="btn btn-secondary">&larr; Back</a>
    </div>


<div class="">
    <div class="text-[#002855] font-semibold">
        <form action="{{ route('courses.update', $course) }}" method="post">
            @csrf
            @method('PUT')
            <x-courses._form :course="$course"/>
            <div class="">
                <a href="{{ route('courses.show', $course) }}" class="btn-secondary">
                    Cancel
                </a>
                 <button type="submit" class=
    "bg-[#0353a4] hover:bg-[#023e7d]
    text-white
    px-2 py-1
    rounded-md
    cursor-pointer
    ">Update Course</button>
            </div>
        
        </form>
    </div>
</div>
</div>
</x-layouts.app>