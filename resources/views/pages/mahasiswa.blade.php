
@extends('layouts.master')

@section('content')

    <h2 class="mb-3">Daftar Mahasiswa</h2>

    <ul class="list-group">
        @foreach ($mahasiswa as $nama)
            <li class="list-group-item">
                {{ $nama }}
            </li>
        @endforeach
    </ul>

@endsection
