@extends('layout')

@section('content')
<h2 class="text-3xl font-semibold mb-6 text-center">Blog Saya</h2>

@php
$posts = [
[
'title' => 'Keahlian Saya dalam Bahasa Pemrograman',
'image' => 'https://via.placeholder.com/300x200',
'content' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
],
[
'title' => 'Minat dan Bakat Saya dalam Editing',
'image' => 'https://via.placeholder.com/300x200',
'content' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
],
[
'title' => 'Kemampuan Saya dalam Berjualan',
'image' => 'https://via.placeholder.com/300x200',
'content' => 'lorem ipsum dolor sit amet, consectetur adipiscing elit. Sed do eiusmod tempor incididunt ut labore et dolore magna aliqua.'
],
];
@endphp

<div class="grid md:grid-cols-3 gap-6">
    @foreach ($posts as $post)
    <div class="bg-white shadow-md rounded-xl p-5 hover:shadow-lg transition">
        <img src="{{ $post['image'] }}" class="rounded-md mb-4" alt="Gambar Blog">
        <h3 class="text-xl font-bold mb-2">{{ $post['title'] }}</h3>
        <p class="text-gray-600 text-sm mb-3">Dipublikasikan pada {{ date('d M Y') }}</p>
        <p class="text-gray-700 mb-4">{{ $post['content'] }}</p>
        <a href="#" class="text-blue-600 hover:underline">Baca selengkapnya →</a>
    </div>
    @endforeach
</div>
@endsection