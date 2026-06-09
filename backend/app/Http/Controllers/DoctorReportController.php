<?php

namespace App\Http\Controllers;

use App\Models\DoctorSchedule;
use App\Models\PatientScheduleSelection;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;

class DoctorReportController extends Controller
{
    public function stats(Request $request)
    {
        $validated = $request->validate([
            'from_date' => ['nullable', 'date'],
            'to_date' => ['nullable', 'date', 'after_or_equal:from_date'],
        ]);

        $from = $validated['from_date'] ?? now()->startOfMonth()->toDateString();
        $to = $validated['to_date'] ?? now()->endOfMonth()->toDateString();

        $doctorId = $request->user()->id;

        $scheduleIds = DoctorSchedule::query()
            ->where('doctor_id', $doctorId)
            ->pluck('id');

        if ($scheduleIds->isEmpty()) {
            return response()->json([
                'message' => 'Data statistik dokter berhasil diambil.',
                'data' => [
                    'period' => ['from' => $from, 'to' => $to],
                    'total_visits' => 0,
                    'avg_wait_time' => 0,
                    'daily_trend' => [],
                    'distribution' => ['bpjs' => 0, 'umum' => 0],
                ],
            ]);
        }

        $baseQuery = PatientScheduleSelection::query()
            ->whereIn('doctor_schedule_id', $scheduleIds)
            ->whereBetween('appointment_date', [$from, $to]);

        $totalVisits = (clone $baseQuery)->whereNotIn('status', ['cancelled', 'skipped'])->count();

        $avgWaitTime = (clone $baseQuery)
            ->whereNotNull('called_at')
            ->whereNotNull('started_at')
            ->get()
            ->avg(fn ($r) => Carbon::parse($r->started_at)->diffInMinutes(Carbon::parse($r->called_at)));

        $dailyTrend = (clone $baseQuery)
            ->selectRaw('appointment_date, COUNT(*) as total')
            ->groupBy('appointment_date')
            ->orderBy('appointment_date')
            ->get();

        $bpjs = (clone $baseQuery)->where('patient_type', 'bpjs')->whereNotIn('status', ['cancelled', 'skipped'])->count();
        $umum = (clone $baseQuery)->where('patient_type', 'umum')->whereNotIn('status', ['cancelled', 'skipped'])->count();

        return response()->json([
            'message' => 'Data statistik dokter berhasil diambil.',
            'data' => [
                'period' => ['from' => $from, 'to' => $to],
                'total_visits' => $totalVisits,
                'avg_wait_time' => round($avgWaitTime ?: 0),
                'daily_trend' => $dailyTrend,
                'distribution' => ['bpjs' => $bpjs, 'umum' => $umum],
            ],
        ]);
    }
}
