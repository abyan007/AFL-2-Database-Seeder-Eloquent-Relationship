@extends('layout')

@section('content')
<div class="container">
    <div class="bg-white rounded-lg shadow p-6">
        @if($project->image)
        <img src="{{ $project->image }}" alt="{{ $project->title }}" class="w-full h-64 object-cover rounded-md mb-4">
        @endif

        <h1 class="text-3xl font-bold mb-2">{{ $project->title }}</h1>
        <p class="text-sm text-gray-600">By: {{ $project->user->name ?? '—' }}</p>
        <p class="text-sm text-gray-600 mb-2">Tech: {{ $project->tech }}</p>

        <div class="prose mb-4">{!! nl2br(e($project->description)) !!}</div>

        @if($project->skills && $project->skills->count())
        <p class="text-sm text-gray-600">Skills: <span class="font-medium">{{ $project->skills->pluck('name')->join(', ') }}</span></p>
        @endif

        @if($project->link)
        <p class="mt-3"><a href="{{ $project->link }}" class="text-blue-600 hover:underline" target="_blank">Visit project</a></p>
        @endif

        <p class="mt-4"><a href="{{ route('project.index') }}" class="text-gray-600 hover:underline">← Back to projects</a></p>
    </div>
</div>
@endsection