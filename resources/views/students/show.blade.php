@extends('layouts.app')

@section('content')
    <div class="bg-white shadow-md border border-black rounded-lg overflow-hidden max-w-xl mx-auto">
        <img src="{{ $student['foto'] }}" alt="Foto" class="rounded-full w-48 h-48 object-cover mx-auto mt-6 mb-4">
        <div class="p-6">
            <h2 class="text-2xl font-bold mb-2">{{ $student['nama'] }}</h2>
            <p class="text-gray-700 mb-1"><strong>Kelas:</strong> {{ $student['kelas'] }}</p>
            <p class="text-gray-700 mb-1"><strong>Hobi:</strong> {{ $student['hobi'] }}</p>
            <p class="text-gray-700 mb-3"><strong>Deskripsi:</strong> {{ $student['deskripsi'] }}</p>
            <x-button :href="url('/students')" text="Kembali ke Daftar" />
        </div>
    </div>
@endsection
