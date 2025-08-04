@extends('layouts.app')

@section('content')
    <h1 class="text-2xl font-bold mb-4">Daftar Siswa</h1>
    <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
        @foreach ($students as $student)
            <div class="bg-white shadow-md border border-black rounded-lg overflow-hidden flex items-start p-4">
                <img src="{{ $student['foto'] }}" alt="Foto" class="rounded-full w-32 h-32 object-cover mr-4">
                
                <div class="flex-1">
                    <h2 class="text-xl font-semibold">{{ $student['nama'] }}</h2>
                    <p class="text-gray-600">{{ $student['kelas'] }} - {{ $student['hobi'] }}</p>
                    
                    {{-- Tambahkan margin atas agar tombol agak ke bawah --}}
                    <div class="mt-4">
                        <x-button :href="url('/students/' . $student['id'])" text="Lihat Detail" />
                    </div>
                </div>
            </div>
        @endforeach
    </div>
@endsection
