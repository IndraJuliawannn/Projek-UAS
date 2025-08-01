@extends('layouts.app')

@section('content')
    <div class="container mx-auto px-4 py-8">
        <h1 class="text-2xl font-bold mb-6">Dashboard</h1>

        <div class="bg-white shadow-md rounded p-6">
            <p class="text-gray-700 text-lg">
                Selamat datang di sistem perpustakaan! Anda berhasil login.
            </p>

            <div class="mt-6 space-x-2">
                <a href="{{ route('books.index') }}"
                    class="inline-block bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                    Kelola Buku 📚
                </a>
                
                <a href="{{ route('members.index') }}"
                    class="inline-block bg-gray-800 hover:bg-gray-900 text-white px-4 py-2 rounded">
                    Kelola Anggota 👥
                </a>
            </div>
        </div>
    </div>
@endsection
