<x-layouts.app title="Edit Student">
    <h1
    class="text-4xl 
            font-bold
            text-[#001845]
            text-center"
    >Edit Student</h1>

    <form action="{{ route('students.update', $student) }}" method="POST">
        @csrf
        @method('PUT')
        @include('student._form')
        <!-- <x-students.form :student="$student" /> -->

        <button type="submit" class=
    "bg-[#0353a4] hover:bg-[#023e7d]
    text-white
    px-2 py-1
    rounded-md
    cursor-pointer
    ">
            Update Student
        </button>
        <a href="{{ route('students.show', $student) }}"></a>

    </form>
</x-layouts.app>