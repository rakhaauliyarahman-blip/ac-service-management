@php
    $user = Auth::user();
    $role = $user->role ?? 'guest';
@endphp

<aside class="w-64 bg-blue-800 text-white flex flex-col">
    <div class="p-4 text-center text-xl font-bold border-b border-blue-700">
        AC Service
    </div>

    <nav class="flex-1 p-4 space-y-2">
        @if ($role === 'admin')
            <a href="{{ route('admin.dashboard') }}" class="block px-4 py-2 rounded hover:bg-blue-700">🏠 Dashboard</a>
            <a href="{{ route('admin.employees') }}" class="block px-4 py-2 rounded hover:bg-blue-700">👷 Data Karyawan</a>
            <a href="{{ route('admin.clients') }}" class="block px-4 py-2 rounded hover:bg-blue-700">🏢 Data Klien</a>
            <a href="{{ route('admin.schedules') }}" class="block px-4 py-2 rounded hover:bg-blue-700">🗓 Jadwal Maintenance</a>
            <a href="{{ route('admin.reports') }}" class="block px-4 py-2 rounded hover:bg-blue-700">📄 Laporan Servis</a>

        @elseif ($role === 'teknisi')
            <a href="{{ route('teknisi.dashboard') }}" class="block px-4 py-2 rounded hover:bg-blue-700">🏠 Dashboard</a>
            <a href="{{ route('teknisi.tasks') }}" class="block px-4 py-2 rounded hover:bg-blue-700">🧰 Tugas Saya</a>
            <a href="{{ route('teknisi.reports') }}" class="block px-4 py-2 rounded hover:bg-blue-700">📋 Laporan Servis</a>

        @elseif ($role === 'client')
            <a href="{{ route('client.dashboard') }}" class="block px-4 py-2 rounded hover:bg-blue-700">🏠 Dashboard</a>
            <a href="{{ route('client.schedules') }}" class="block px-4 py-2 rounded hover:bg-blue-700">📅 Jadwal Servis</a>
            <a href="{{ route('client.history') }}" class="block px-4 py-2 rounded hover:bg-blue-700">📜 Riwayat Servis</a>
        @endif
    </nav>

    <footer class="p-3 text-center text-xs border-t border-blue-700">
        {{ ucfirst($role) }} Panel
    </footer>
</aside>
