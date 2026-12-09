@extends('components.layouts.app')

@section('title', 'Edit Course')

@section('content')
    <h1>Edit course</h1>
    
    <form action="{{ route('courses.update', $course) }}" method="POST">
        @csrf
        @method('PUT')
        @include('course._form')
        <button type="submit" class="btn">Update</button>
        <a href="{{ route('courses.show', $course) }}">Cancel</a>
        
    </form>

@endsection