@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Hasil Pencarian: "{{ $query }}"</h1>

    <h3>📚 Buku</h3>
    @if($books->count())
        <ul>
            @foreach($books as $book)
                <li>{{ $book->title }} - {{ $book->author }}</li>
            @endforeach
        </ul>
    @else
        <p>Tidak ada buku ditemukan.</p>
    @endif

    <h3>👤 Member</h3>
    @if($members->count())
        <ul>
            @foreach($members as $member)
                <li>{{ $member->name }} ({{ $member->email }})</li>
            @endforeach
        </ul>
    @else
        <p>Tidak ada member ditemukan.</p>
    @endif
</div>
@endsection
