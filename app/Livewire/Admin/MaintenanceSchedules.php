<?php

namespace App\Livewire\Admin;

use Livewire\Component;
use App\Models\MaintenanceSchedule;
use App\Models\Client;
use App\Models\Unit;
use App\Models\ClientLocation;
use App\Models\Employee;

class MaintenanceSchedules extends Component
{
    public $schedules, $client_id, $unit_id, $location_id, $technician_id, $tanggal_jadwal, $status, $keterangan;
    public $scheduleId;

    public function render()
    {
        $this->schedules = MaintenanceSchedule::with(['client', 'unit', 'technician'])
            ->latest()
            ->get();

        return view('livewire.admin.maintenance-schedules', [
            'clients' => Client::all(),
            'technicians' => Employee::where('role', 'teknisi')->get(),
            'locations' => ClientLocation::all(),
            'units' => Unit::all(),
        ]);
    }

    public function resetFields()
    {
        $this->scheduleId = null;
        $this->client_id = $this->unit_id = $this->location_id = $this->technician_id = null;
        $this->tanggal_jadwal = $this->status = $this->keterangan = null;
    }

    public function store()
    {
        $this->validate([
            'client_id' => 'required',
            'unit_id' => 'required',
            'location_id' => 'required',
            'technician_id' => 'required',
            'tanggal_jadwal' => 'required|date',
        ]);

        MaintenanceSchedule::updateOrCreate(
            ['id' => $this->scheduleId],
            [
                'client_id' => $this->client_id,
                'unit_id' => $this->unit_id,
                'location_id' => $this->location_id,
                'technician_id' => $this->technician_id,
                'tanggal_jadwal' => $this->tanggal_jadwal,
                'status' => $this->status ?? 'menunggu',
                'keterangan' => $this->keterangan,
            ]
        );

        session()->flash('message', $this->scheduleId ? 'Jadwal berhasil diperbarui.' : 'Jadwal baru berhasil ditambahkan.');
        $this->resetFields();
    }

    public function edit($id)
    {
        $schedule = MaintenanceSchedule::findOrFail($id);
        $this->scheduleId = $id;
        $this->client_id = $schedule->client_id;
        $this->unit_id = $schedule->unit_id;
        $this->location_id = $schedule->location_id;
        $this->technician_id = $schedule->technician_id;
        $this->tanggal_jadwal = $schedule->tanggal_jadwal;
        $this->status = $schedule->status;
        $this->keterangan = $schedule->keterangan;
    }

    public function delete($id)
    {
        MaintenanceSchedule::findOrFail($id)->delete();
        session()->flash('message', 'Jadwal berhasil dihapus.');
    }
}