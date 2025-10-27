<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaintenanceReport extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id', 'technician_id', 'jumlah_unit_servis', 'deskripsi_pekerjaan', 'foto_hasil', 'nota_file', 'status_verifikasi', 'verified_by', 'verified_at'
    ];

    // Relations
    public function schedule()
    {
        return $this->belongsTo(MaintenanceSchedule::class, 'schedule_id');
    }

    public function technician()
    {
        return $this->belongsTo(Employee::class, 'technician_id');
    }

    public function verifier()
    {
        return $this->belongsTo(User::class, 'verified_by');
    }
}
