<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\PatientScheduleSelection;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;

class DoctorScheduleController extends Controller
{
    public function adminDoctors()
    {
        $doctors = User::query()
            ->where('role', 'dokter')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'message' => 'Daftar dokter berhasil diambil.',
            'data' => $doctors,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'day_of_week' => ['nullable', 'integer', 'between:0,6'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $schedules = DoctorSchedule::query()
            ->with(['doctor:id,name,role', 'poli:id,code,name'])
            ->when(isset($validated['doctor_id']), fn ($q) => $q->where('doctor_id', $validated['doctor_id']))
            ->when(isset($validated['poli_id']), fn ($q) => $q->where('poli_id', $validated['poli_id']))
            ->when(isset($validated['day_of_week']), fn ($q) => $q->where('day_of_week', $validated['day_of_week']))
            ->when(array_key_exists('is_active', $validated), fn ($q) => $q->where('is_active', $validated['is_active']))
            ->orderBy('doctor_id')
            ->orderBy('poli_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->map(function ($item) {
                return [
                    'id' => $item->id,
                    'doctor_id' => $item->doctor_id,
                    'doctor_name' => $item->doctor->name,
                    'poli_id' => $item->poli_id,
                    'poli_code' => $item->poli->code,
                    'poli_name' => $item->poli->name,
                    'day_of_week' => $item->day_of_week,
                    'day_label' => $this->dayLabel($item->day_of_week),
                    'start_time' => $item->start_time,
                    'end_time' => $item->end_time,
                    'default_quota' => $item->default_quota,
                    'is_active' => $item->is_active,
                ];
            });

        return response()->json([
            'message' => 'Daftar jadwal dokter berhasil diambil.',
            'data' => $schedules,
        ]);
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'dokter')),
            ],
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'default_quota' => ['nullable', 'integer', 'min:1', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        try {
            $schedule = DoctorSchedule::create([
                ...$validated,
                'default_quota' => $validated['default_quota'] ?? 30,
                'is_active' => $validated['is_active'] ?? true,
            ]);
        } catch (QueryException $exception) {
            if ((int) $exception->getCode() === 23000) {
                return response()->json([
                    'message' => 'Jadwal bentrok: dokter sudah memiliki jadwal pada poli, hari, dan jam mulai tersebut.',
                ], 422);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Jadwal dokter berhasil dibuat.',
            'data' => $schedule->load(['doctor:id,name', 'poli:id,code,name']),
        ], 201);
    }

    public function adminUpdate(Request $request, DoctorSchedule $doctorSchedule)
    {
        $validated = $request->validate([
            'doctor_id' => [
                'sometimes',
                'integer',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'dokter')),
            ],
            'poli_id' => ['sometimes', 'integer', 'exists:polis,id'],
            'day_of_week' => ['sometimes', 'integer', 'between:0,6'],
            'start_time' => ['sometimes', 'date_format:H:i'],
            'end_time' => ['sometimes', 'date_format:H:i'],
            'default_quota' => ['sometimes', 'integer', 'min:1', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $nextStart = $validated['start_time'] ?? $doctorSchedule->start_time;
        $nextEnd = $validated['end_time'] ?? $doctorSchedule->end_time;
        if (strtotime($nextEnd) <= strtotime($nextStart)) {
            return response()->json([
                'message' => 'end_time harus lebih besar dari start_time.',
            ], 422);
        }

        try {
            $doctorSchedule->update($validated);
        } catch (QueryException $exception) {
            if ((int) $exception->getCode() === 23000) {
                return response()->json([
                    'message' => 'Perubahan bentrok dengan jadwal lain milik dokter tersebut.',
                ], 422);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Jadwal dokter berhasil diperbarui.',
            'data' => $doctorSchedule->fresh()->load(['doctor:id,name', 'poli:id,code,name']),
        ]);
    }

    public function adminDestroy(DoctorSchedule $doctorSchedule)
    {
        $doctorSchedule->delete();

        return response()->json([
            'message' => 'Jadwal dokter berhasil dihapus.',
        ]);
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'day_of_week' => ['nullable', 'integer', 'between:0,6'],
        ]);

        $search = $validated['search'] ?? null;

        $schedules = DoctorSchedule::query()
            ->with(['doctor:id,name', 'poli:id,code,name'])
            ->where('is_active', true)
            ->when(isset($validated['poli_id']), function ($query) use ($validated) {
                $query->where('poli_id', $validated['poli_id']);
            })
            ->when(isset($validated['day_of_week']), function ($query) use ($validated) {
                $query->where('day_of_week', $validated['day_of_week']);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->whereHas('doctor', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('poli', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('poli_id')
            ->orderBy('doctor_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($schedule) => $schedule->doctor_id.'-'.$schedule->poli_id)
            ->values()
            ->map(function ($group) {
                $first = $group->first();

                return [
                    'doctor_id' => $first->doctor_id,
                    'doctor_name' => $first->doctor->name,
                    'poli_id' => $first->poli_id,
                    'poli_code' => $first->poli->code,
                    'poli_name' => $first->poli->name,
                    'schedules' => $group->map(function ($item) {
                        return [
                            'doctor_schedule_id' => $item->id,
                            'day_of_week' => $item->day_of_week,
                            'day_label' => $this->dayLabel($item->day_of_week),
                            'start_time' => $item->start_time,
                            'end_time' => $item->end_time,
                            'default_quota' => $item->default_quota,
                        ];
                    })->values(),
                ];
            });

        return response()->json([
            'message' => 'Jadwal dokter berhasil diambil.',
            'data' => $schedules,
        ]);
    }

    public function choose(Request $request)
    {
        $validated = $request->validate([
            'doctor_schedule_id' => ['required', 'integer', 'exists:doctor_schedules,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
        ]);

        $schedule = DoctorSchedule::query()->findOrFail($validated['doctor_schedule_id']);
        $appointmentDate = Carbon::parse($validated['appointment_date']);
        $incomingDayOfWeek = $appointmentDate->dayOfWeek;

        if ($incomingDayOfWeek !== (int) $schedule->day_of_week) {
            return response()->json([
                'message' => 'Tanggal yang dipilih tidak sesuai hari praktik dokter.',
                'expected_day' => $this->dayLabel((int) $schedule->day_of_week),
            ], 422);
        }

        $patientId = $validated['patient_id'] ?? optional(auth()->user()?->patient)->id;

        if (! $patientId) {
            return response()->json([
                'message' => 'patient_id wajib dikirim jika user belum login sebagai pasien.',
            ], 422);
        }

        $patientExists = Patient::query()->whereKey($patientId)->exists();
        if (! $patientExists) {
            return response()->json([
                'message' => 'Data pasien tidak ditemukan.',
            ], 404);
        }

        $selection = DB::transaction(function () use ($schedule, $appointmentDate, $patientId) {
            $existing = PatientScheduleSelection::query()
                ->where('patient_id', $patientId)
                ->where('doctor_schedule_id', $schedule->id)
                ->whereDate('appointment_date', $appointmentDate->toDateString())
                ->where('status', 'booked')
                ->first();

            if ($existing) {
                return ['type' => 'exists', 'data' => $existing];
            }

            $bookedCount = PatientScheduleSelection::query()
                ->where('doctor_schedule_id', $schedule->id)
                ->whereDate('appointment_date', $appointmentDate->toDateString())
                ->where('status', 'booked')
                ->lockForUpdate()
                ->count();

            if ($bookedCount >= (int) $schedule->default_quota) {
                return ['type' => 'full', 'data' => null];
            }

            $created = PatientScheduleSelection::query()->create([
                'patient_id' => $patientId,
                'doctor_schedule_id' => $schedule->id,
                'appointment_date' => $appointmentDate->toDateString(),
                'queue_estimate' => $bookedCount + 1,
                'status' => 'booked',
            ]);

            return ['type' => 'created', 'data' => $created];
        });

        if ($selection['type'] === 'full') {
            return response()->json([
                'message' => 'Kuota jadwal pada tanggal tersebut sudah penuh.',
            ], 409);
        }

        if ($selection['type'] === 'exists') {
            return response()->json([
                'message' => 'Pasien sudah memilih jadwal ini pada tanggal tersebut.',
                'data' => $selection['data'],
            ]);
        }

        return response()->json([
            'message' => 'Jadwal berhasil dipilih.',
            'data' => $selection['data'],
        ], 201);
    }

    public function patientActiveQueue(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
        ]);

        $patientId = $validated['patient_id'] ?? optional(auth()->user()?->patient)->id;
        if (! $patientId) {
            return response()->json([
                'message' => 'patient_id wajib dikirim jika user belum login sebagai pasien.',
            ], 422);
        }

        $activeQueue = PatientScheduleSelection::query()
            ->with([
                'doctorSchedule.doctor:id,name',
                'doctorSchedule.poli:id,name',
            ])
            ->where('patient_id', $patientId)
            ->where('status', 'booked')
            ->orderByDesc('appointment_date')
            ->orderByDesc('id')
            ->first();

        if (! $activeQueue) {
            return response()->json([
                'message' => 'Belum ada antrean aktif.',
                'data' => null,
            ]);
        }

        $schedule = $activeQueue->doctorSchedule;
        $doctorName = $schedule?->doctor?->name;
        $poliName = $schedule?->poli?->name;

        $queueNumber = (int) ($activeQueue->queue_estimate ?? 0);
        $currentNumber = max($queueNumber - 1, 0);

        return response()->json([
            'message' => 'Antrean aktif berhasil diambil.',
            'data' => [
                'id' => $activeQueue->id,
                'status' => $activeQueue->status,
                'appointment_date' => optional($activeQueue->appointment_date)->toDateString(),
                'queue_estimate' => $queueNumber,
                'current_number' => $currentNumber,
                'doctor_schedule_id' => $activeQueue->doctor_schedule_id,
                'doctor_name' => $doctorName,
                'poli_name' => $poliName,
                'start_time' => $schedule?->start_time,
                'end_time' => $schedule?->end_time,
                'created_at' => $activeQueue->created_at,
            ],
        ]);
    }

    private function dayLabel(int $dayOfWeek): string
    {
        return match ($dayOfWeek) {
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => '-',
        };
    }
}
