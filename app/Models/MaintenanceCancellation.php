<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Factories\HasFactory;

class MaintenanceCancellation extends Model
{
    use HasFactory;

    protected $fillable = [
        'schedule_id', 'client_id', 'alasan', 'tanggal_batal'
    ];

    // Relations
    public function schedule()
    {
        return $this->belongsTo(MaintenanceSchedule::class, 'schedule_id');
    }

    public function client()
    {
        return $this->belongsTo(Client::class);
    }
}
