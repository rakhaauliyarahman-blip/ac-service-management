<div class="p-6">
    <h1 class="text-2xl font-bold mb-4">Kelola Jadwal Maintenance AC</h1>

    @if (session()->has('message'))
        <div class="bg-green-100 text-green-700 p-2 rounded mb-4">
            {{ session('message') }}
        </div>
    @endif

    <form wire:submit.prevent="store" class="grid grid-cols-2 gap-3 bg-gray-100 p-4 rounded">
        <select wire:model="client_id" class="p-2 border rounded">
            <option value="">Pilih Klien</option>
            @foreach ($clients as $client)
                <option value="{{ $client->id }}">{{ $client->nama_perusahaan }}</option>
            @endforeach
        </select>

        <select wire:model="technician_id" class="p-2 border rounded">
            <option value="">Pilih Teknisi</option>
            @foreach ($technicians as $tech)
                <option value="{{ $tech->id }}">{{ $tech->nama }}</option>
            @endforeach
        </select>

        <select wire:model="location_id" class="p-2 border rounded">
            <option value="">Pilih Lokasi</option>
            @foreach ($locations as $loc)
                <option value="{{ $loc->id }}">{{ $loc->nama_lokasi }}</option>
            @endforeach
        </select>

        <select wire:model="unit_id" class="p-2 border rounded">
            <option value="">Pilih Unit</option>
            @foreach ($units as $unit)
                <option value="{{ $unit->id }}">{{ $unit->kode_unit }}</option>
            @endforeach
        </select>

        <input type="datetime-local" wire:model="tanggal_jadwal" class="p-2 border rounded col-span-2">
        <input type="text" wire:model="keterangan" placeholder="Keterangan" class="p-2 border rounded col-span-2">

        <button class="col-span-2 bg-blue-600 text-white p-2 rounded">
            {{ $scheduleId ? 'Perbarui Jadwal' : 'Tambah Jadwal' }}
        </button>
    </form>

    <table class="w-full mt-6 border">
        <thead class="bg-gray-200">
            <tr>
                <th class="p-2 border">Klien</th>
                <th class="p-2 border">Teknisi</th>
                <th class="p-2 border">Unit</th>
                <th class="p-2 border">Tanggal</th>
                <th class="p-2 border">Status</th>
                <th class="p-2 border">Aksi</th>
            </tr>
        </thead>
        <tbody>
            @foreach ($schedules as $sch)
                <tr class="border">
                    <td class="p-2">{{ $sch->client->nama_perusahaan ?? '-' }}</td>
                    <td class="p-2">{{ $sch->technician->nama ?? '-' }}</td>
                    <td class="p-2">{{ $sch->unit->kode_unit ?? '-' }}</td>
                    <td class="p-2">{{ $sch->tanggal_jadwal }}</td>
                    <td class="p-2">{{ ucfirst($sch->status) }}</td>
                    <td class="p-2">
                        <button wire:click="edit({{ $sch->id }})" class="text-blue-600">Edit</button> |
                        <button wire:click="delete({{ $sch->id }})" class="text-red-600">Hapus</button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
