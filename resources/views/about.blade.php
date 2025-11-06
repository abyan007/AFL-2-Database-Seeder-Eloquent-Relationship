@extends('layout')

@section('content')
<div class="grid md:grid-cols-2 gap-8 items-center">
    <img src="{{ asset('images/abyan.png') }}" alt="Foto Profil" class="rounded-2xl shadow-md">

    <div>
        <h2 class="text-3xl font-semibold mb-3">Tentang Saya</h2>
        <p class="text-gray-700 leading-relaxed">
            Saya adalah mahasiswa Universitas Cinema yang memiliki ketertarikan dalam bidang teknologi, desain, dan pengembangan web.
            Saya percaya bahwa teknologi dapat menjadi jembatan untuk menciptakan solusi yang bermanfaat bagi masyarakat.
        </p>
        <ul class="mt-4 text-gray-700">
            <li><strong>Nama:</strong> Muhammad Abyan</li>
            <li><strong>Jurusan:</strong> Informatika</li>
            <li><strong>Email:</strong> abyan@example.com</li>
        </ul>
    </div>
</div>
@endsection