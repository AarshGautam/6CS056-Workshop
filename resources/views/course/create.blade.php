@extends('layouts.app')

@section('title', 'Create Course')

@section('content')
    <h1>Create Course</h1>
    @if ($errors->any())
        <div style="color: red;">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form action="{{ route('courses.store') }}" method="POST">
        @csrf
        @include('course._form', ['course' => new \App\Models\Course(['is_active' => true])])

        <div>
            <button type="submit" class="btn">Create Course</button>
            <a href="{{ route('courses.index') }}">Cancel</a>
        </div>
    </form>
@endsection
