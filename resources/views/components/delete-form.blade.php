@props(['action'])

<form action="{{ $action }}" method="post" class="inline-form"
onsubmit="return confirm('Are you sure you want to delete this record?')">
    @csrf
    @method('DELETE')
    <button type="submit" class="btn">Delete</button>
</form>