@extends('layout')

@section('content')
<h2 class="text-3xl font-semibold mb-6 text-center">Hubungi Saya</h2>

<div class="max-w-xl mx-auto bg-white shadow-lg rounded-2xl p-8">
    <form>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Nama</label>
            <input type="text" class="w-full border border-gray-300 rounded-lg p-3" placeholder="Masukkan nama Anda">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Email</label>
            <input type="email" class="w-full border border-gray-300 rounded-lg p-3" placeholder="Masukkan email Anda">
        </div>
        <div class="mb-4">
            <label class="block text-gray-700 mb-2">Pesan</label>
            <textarea class="w-full border border-gray-300 rounded-lg p-3" rows="4" placeholder="Tulis pesan Anda"></textarea>
        </div>
        <button type="submit" class="bg-blue-600 text-white px-6 py-2 rounded-full hover:bg-blue-700">Kirim</button>
    </form>
</div>
@endsection