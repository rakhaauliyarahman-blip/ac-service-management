<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Employee extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nik', 'nama', 'jabatan', 'role', 'alamat', 'no_hp', 'tgl_masuk', 'status'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function maintenanceSchedules()
    {
        return $this->hasMany(MaintenanceSchedule::class, 'technician_id');
    }

    public function maintenanceReports()
    {
        return $this->hasMany(MaintenanceReport::class, 'technician_id');
    }
}