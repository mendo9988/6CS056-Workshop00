<x-layouts.app title="Create Student">
    <h1>Create a Student</h1>

    <form action="{{ route('students.store') }}" method="POST"
    >
        @csrf
        <x-students.form :student="new \App\Models\Student()"/>
        <button type="submit" 
        class=
    "bg-[#0353a4] hover:bg-[#023e7d]
    text-white
    px-2 py-1
    rounded-md
    cursor-pointer
    ">Create Student</button>
        <a href="{{ route('students.index') }}">Cancel</a>
        
    </form>
</x-layouts.app>
