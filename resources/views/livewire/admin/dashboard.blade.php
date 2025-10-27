@extends('layouts.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="p-4 bg-white rounded shadow">
    <h2 class="text-lg font-bold mb-3">Selamat Datang, {{ Auth::user()->name }}</h2>
    <p>Ini adalah panel Admin untuk mengelola data karyawan, klien, jadwal, dan laporan servis.</p>
</div>
@endsection
