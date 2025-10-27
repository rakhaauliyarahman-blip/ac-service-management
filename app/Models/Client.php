<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class Client extends Model
{
    use HasFactory;

    protected $fillable = [
        'user_id', 'nama_perusahaan', 'pic_name', 'email', 'no_hp', 'alamat_kantor'
    ];

    // Relations
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function locations()
    {
        return $this->hasMany(ClientLocation::class);
    }

    public function units()
    {
        return $this->hasMany(Unit::class);
    }

    public function maintenanceSchedules()
    {
        return $this->hasMany(MaintenanceSchedule::class);
    }

    public function cancellations()
    {
        return $this->hasMany(MaintenanceCancellation::class);
    }
}
