<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sejuk AC - Solusi Udara Dingin Anda</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <style>
        body { font-family: 'Inter', sans-serif; }
    </style>
</head>
<body class="bg-gray-50 text-gray-800">

    {{-- Navbar --}}
    <header class="bg-white shadow-sm sticky top-0 z-50">
        <div class="max-w-7xl mx-auto px-6 py-4 flex justify-between items-center">
            <div class="flex items-center space-x-2">
                <img src="https://cdn-icons-png.flaticon.com/512/1684/1684375.png" alt="Logo" class="w-8 h-8">
                <h1 class="text-lg font-bold text-blue-700">Sejuk AC</h1>
                <span class="text-sm text-gray-500">- Solusi Udara Dingin Anda</span>
            </div>

            <nav class="flex items-center space-x-6">
                <a href="#layanan" class="hover:text-blue-600 font-medium">Layanan</a>
                <a href="#keunggulan" class="hover:text-blue-600 font-medium">Keunggulan</a>
                <a href="#testimoni" class="hover:text-blue-600 font-medium">Testimoni</a>
                <div class="space-x-2">
                    <a href="{{ route('login') }}" class="px-4 py-2 border border-blue-600 text-blue-600 rounded-lg hover:bg-blue-600 hover:text-white transition">Login</a>
                    <a href="{{ route('register') }}" class="px-4 py-2 bg-blue-600 text-white rounded-lg hover:bg-blue-700 transition">Daftar</a>
                </div>
            </nav>
        </div>
    </header>

    {{-- Hero Section --}}
    <section class="bg-gradient-to-r from-blue-500 to-indigo-600 text-white">
        <div class="max-w-7xl mx-auto px-6 py-20 grid grid-cols-1 md:grid-cols-2 items-center gap-10">
            <div>
                <h2 class="text-4xl font-bold mb-4">Pendingin Optimal, Bisnis Lancar</h2>
                <p class="text-lg mb-6 leading-relaxed">
                    Layanan maintenance AC terbaik untuk kenyamanan dan efisiensi bisnis Anda.
                    Dapatkan servis rutin, perbaikan cepat, dan garansi profesional.
                </p>
                <a href="{{ route('login') }}" class="bg-teal-400 hover:bg-teal-500 text-white font-semibold px-6 py-3 rounded-lg transition">Jadwalkan Servis Sekarang</a>
            </div>
            <div class="flex justify-center">
                <img src="https://img.freepik.com/free-photo/man-cleaning-air-conditioner_23-2149370164.jpg?w=740" alt="Teknisi Servis AC" class="rounded-2xl shadow-lg">
            </div>
        </div>
    </section>
