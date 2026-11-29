<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Course Create</title>
</head>
<body>
    <h1>Create Course</h1>
    <form action="/courses" method="POST">
        @csrf
        <div>
            <label for="name" >Name</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}">
        </div>
        <br>
        <div>
            <label for="description">Description</label>
            <input type="text" name="description" id="description" value="{{ old('description') }}">
        </div> <br>

        <div>
            <label for="duration">Duration</label>
            <input type="number" name="duration" id="duration" value="{{ old('duration') }}">
        </div>
        <br>
        <div>
            <label for="fee">Fee</label>
            <input type="number" name="fee" id="fee" value="{{ old('fee') }}">
        </div>
        <br>
        <div>
            <label for="difficulty">Difficulty</label>
            <input type="enum" name="difficulty" id="difficulty" value="{{ old('difficulty') }}">
        </div>
        <br>
        <div>
            <label for="is_active">Status</label>
            <input type="name" name="is_active" id="is_active" value="{{ old('is_active') }}">
        </div>
        <br>
       
        <button type="submit">Create Course</button>
        @if($errors->any())
            <div>
                <h3>Please fix the following error:</h3>
                <ul>
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif
    </form>
    <br>
    <a href="/courses">Back to courses</a>
</body>
</html>