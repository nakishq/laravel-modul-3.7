@extends('layouts.master')

@section('content')
<div class="mt-3">
    <h1 class="fw-bold">Selamat datang!!</h1>
    <h2 class="fw-bold">
        Perkenalkan saya {{ $nama }}, dari kelas {{ $kelas }} dengan nim {{ $nim }}
    </h2>
</div>
@endsection