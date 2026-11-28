<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Edit</title>
</head>
<body>
    <h1>Edit course</h1>

    @if ($errors->any())
        <h3>Please fix the errors</h3>
        <ul>
            @foreach ($errors as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    @endif

    <form action="/courses/{{ $course->id }}" method="POST">
        @csrf
        @method('PUT')
        <div>
        <label for="name">Name</label>
        <input type="text" id="name" name="name" value="{{ old('name', $course->name) }}">
       </div> 
       <br>
       <div>
        <label for="description">Description</label>
        <input type="text" id="description" name="description" value="{{ old('description', $course->email) }}">
       </div>
       <br>
       <div>
        <label for="duration">Duration</label>
        <input type="text" id="duration" name="duration" value="{{ old('duration', $course->duration) }}">
       </div>
       <br>
       <div>
            <label for="fee">Fee</label>
            <input type="text" id="fee" name="fee"
            value="{{ old('phone', $course->fee) }}">
       </div>
       <br>
       <div>
        <label for="difficulty">Difficulty</label>
        <textarea name="difficulty" id="difficulty">{{ old('address', $course->address) }}</textarea>
       </div>
       <br>
       <div>
        <label for="status">Status</label>
        <input type="text" id="status" name="status" value="{{ old('status', $course->status) }}">
       </div>
       <br>
       <button type="submit">
        Update submit
       </button>
    </form>
    
    <br>
    <a href="/courses">Back to Courses</a>
    </form>
</body>
</html>