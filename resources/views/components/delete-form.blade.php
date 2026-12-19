@props(['action'])

<form action="{{ $action }}" method="post" class="inline-form"
onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" 
    class=
    "bg-[#0353a4] hover:bg-[#023e7d]
    text-white
    px-2 py-1
    rounded-md
    cursor-pointer
    ">
        Delete
        </button>
</form>