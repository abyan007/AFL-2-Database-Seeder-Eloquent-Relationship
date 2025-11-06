@extends('layout')

@section('content')
<div class="container">
    <h1 class="text-3xl font-semibold mb-4">Project</h1>

    @if(isset($projects) && $projects->count())
    <div class="grid md:grid-cols-2 gap-6">
        @foreach($projects as $proj)
        <div class="bg-white rounded-lg shadow p-5">
            @if($proj->image)
            <img src="{{ $proj->image }}" alt="{{ $proj->title }}" class="w-full h-48 object-cover rounded-md mb-4">
            @endif
            <h2 class="text-xl font-bold"><a href="{{ route('project.show', $proj->id) }}" class="hover:underline">{{ $proj->title }}</a></h2>
            <p class="text-sm text-gray-600">By: {{ $proj->user->name ?? '—' }}</p>
            <p class="text-sm text-gray-600">Tech: {{ $proj->tech }}</p>
            <p class="mt-2 text-gray-700">{{ $proj->description }}</p>

            @if($proj->skills && $proj->skills->count())
            <p class="mt-3 text-sm text-gray-600">Skills: <span class="font-medium">{{ $proj->skills->pluck('name')->join(', ') }}</span></p>
            @endif

            @if($proj->link)
            <p class="mt-3"><a href="{{ $proj->link }}" class="text-blue-600 hover:underline" target="_blank">Lihat project</a></p>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-600">Belum ada project yang ditambahkan.</p>
    @endif

</div>
@endsection