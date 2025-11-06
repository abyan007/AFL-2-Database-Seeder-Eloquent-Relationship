@extends('layout')

@section('content')
<div class="container">
    <h1 class="text-3xl font-semibold mb-4">Skill</h1>

    @if(isset($skills) && $skills->count())
    <div class="grid md:grid-cols-3 gap-4">
        @foreach($skills as $skill)
        <div class="bg-white rounded-lg shadow p-4">
            <h3 class="font-bold">{{ $skill->name }}</h3>
            <p class="text-sm text-gray-600">Level: {{ $skill->level }}</p>
            <p class="mt-2 text-gray-700">{{ $skill->description }}</p>
            @if($skill->projects && $skill->projects->count())
            <p class="mt-3 text-sm text-gray-600">Used in: <span class="font-medium">{{ $skill->projects->pluck('title')->join(', ') }}</span></p>
            @endif
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-600">Belum ada skill yang ditambahkan.</p>
    @endif

</div>
@endsection