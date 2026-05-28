@extends('layouts.main')

@section('content')
    <h1>Daftar Mata Kuliah</h1>

    <ul>
        @foreach ($matkul as $m)
            <li>{{ $m }}</li>
        @endforeach
    </ul>
@endsection
