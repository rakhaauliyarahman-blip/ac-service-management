<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Unit extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'location_id', 'kode_unit', 'merk', 'tipe', 'kapasitas', 'kondisi', 'tanggal_pemasangan', 'status', 'last_maintenance'
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function location()
    {
        return $this->belongsTo(ClientLocation::class, 'location_id');
    }

    public function maintenanceSchedules()
    {
        return $this->hasMany(MaintenanceSchedule::class);
    }
}
