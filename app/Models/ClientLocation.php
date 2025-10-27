<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class ClientLocation extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'nama_lokasi', 'alamat', 'kontak_lokasi'
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class, 'location_id');
    }

    public function maintenanceSchedules()
    {
        return $this->hasMany(MaintenanceSchedule::class, 'location_id');
    }
}
