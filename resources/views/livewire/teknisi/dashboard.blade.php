@extends('layouts.app')

@section('title', 'Dashboard Klien')

@section('content')
<div class="p-6 bg-white rounded-xl shadow">
    <h2 class="text-xl font-semibold mb-3">Selamat Datang, {{ Auth::user()->name }}</h2>
    <p class="text-gray-700">Lihat jadwal maintenance, histori servis, dan status pekerjaan Anda di sini.</p>
</div>
@endsection
