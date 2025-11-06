@extends('layout')

@section('content')
<div class="container">
    <h1 class="text-3xl font-semibold mb-4">Experience</h1>

    @if(isset($experiences) && $experiences->count())
    <div class="space-y-6">
        @foreach($experiences as $exp)
        <div class="bg-white shadow rounded-lg p-5">
            <h2 class="text-xl font-bold">{{ $exp->company }} — {{ $exp->position }}</h2>
            <p class="text-sm text-gray-600">By: {{ $exp->user->name ?? '—' }}</p>
            <p class="text-sm text-gray-600">{{ $exp->start_year }} @if($exp->end_year) — {{ $exp->end_year }} @else — Present @endif</p>
            <p class="mt-2 text-gray-700">{{ $exp->description }}</p>
        </div>
        @endforeach
    </div>
    @else
    <p class="text-gray-600">Belum ada pengalaman yang ditambahkan.</p>
    @endif

</div>
@endsection