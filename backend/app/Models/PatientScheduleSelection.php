<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_id',
    'doctor_schedule_id',
    'appointment_date',
    'queue_estimate',
    'status',
])]
class PatientScheduleSelection extends Model
{
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'queue_estimate' => 'integer',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctorSchedule()
    {
        return $this->belongsTo(DoctorSchedule::class);
    }
}

