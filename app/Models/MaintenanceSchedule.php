<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaintenanceSchedule extends Model
{
    use HasFactory;

    protected $fillable = [
        'client_id', 'unit_id', 'location_id', 'technician_id', 'tanggal_jadwal', 'status', 'keterangan'
    ];

    // Relations
    public function client()
    {
        return $this->belongsTo(Client::class);
    }

    public function unit()
    {
        return $this->belongsTo(Unit::class);
    }

    public function location()
    {
        return $this->belongsTo(ClientLocation::class, 'location_id');
    }

    public function technician()
    {
        return $this->belongsTo(Employee::class, 'technician_id');
    }

    public function report()
    {
        return $this->hasOne(MaintenanceReport::class, 'schedule_id');
    }

    public function cancellation()
    {
        return $this->hasOne(MaintenanceCancellation::class, 'schedule_id');
    }

    public function notifications()
    {
        return $this->hasMany(Notification::class, 'schedule_id');
    }
}
