@extends('layouts.base')

@section('content')

<div>
    <h2>Projects:</h2>
    <hr>
    <ul>
        @foreach ($projects as $project)
            <li><a href="{{ route('projects.show', ['project' => $project->slug]) }}">{{ $project->id }}: {{ $project->title }}</a></li>
        @endforeach
    </ul>
</div>

@endsection
