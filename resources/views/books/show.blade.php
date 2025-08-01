@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Detail Buku</h1>

    @if ($book->cover)
        <img src="{{ asset('uploads/' . $book->cover) }}" alt="Cover Buku" width="120">
    @endif
    
    <div class="mb-3">
        <strong>Judul:</strong> {{ $book->title }}
    </div>
    <div class="mb-3">
        <strong>Penulis:</strong> {{ $book->author }}
    </div>
    <div class="mb-3">
        <strong>Penerbit:</strong> {{ $book->publisher }}
    </div>
    <div class="mb-3">
        <strong>Tahun:</strong> {{ $book->year }}
    </div>

    <a href="{{ route('books.index') }}" class="btn btn-secondary">Kembali ke Daftar Buku</a>
    <a href="{{ route('books.edit', $book->id) }}" class="btn btn-warning">Edit Buku</a>
</div>
@endsection
