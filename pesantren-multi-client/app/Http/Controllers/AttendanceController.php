<?php

namespace App\Http\Controllers;

use App\Models\AcademicAttendance;
use App\Models\Schedule;
use App\Models\Student;
use Illuminate\Http\Request;

class AttendanceController extends Controller
{
public function create(Request $request, $client = null, $scheduleId = null)
{
    $id = $scheduleId ?? $request->route('scheduleId') ?? $client;

    $schedule = Schedule::withoutGlobalScopes()
        ->with(['classRoom', 'subject', 'teacher'])
        ->findOrFail($id);

    $students = Student::withoutGlobalScopes()
        ->where('class_id', $schedule->class_id)
        ->where('status', 'active')
        ->orderBy('full_name')
        ->get();

    $date = $request->query('date', now()->format('Y-m-d'));

    $existingAttendances = AcademicAttendance::where('schedule_id', $schedule->id)
        ->where('date', $date)
        ->get()
        ->keyBy('student_id');

    return view('client.admin.attendance', compact('schedule', 'students', 'date', 'existingAttendances'));
}

public function store(Request $request, $client = null, $scheduleId = null)
{
    $id = $scheduleId ?? $request->route('scheduleId') ?? $client;

    $request->validate([
        'date' => 'required|date',
        'attendance' => 'required|array',
        'attendance.*.status' => 'required|in:hadir,sakit,izin,alpa',
    ]);

    $schedule = Schedule::withoutGlobalScopes()->findOrFail($id);

    foreach ($request->attendance as $studentId => $data) {
        AcademicAttendance::updateOrCreate(
            [
                'schedule_id' => $schedule->id,
                'student_id' => $studentId,
                'date' => $request->date,
            ],
            [
                'status' => $data['status'],
                'note' => $data['note'] ?? null,
            ]
        );
    }

    $slug = is_object($client) ? ($client->slug ?? 'al-hikmah') : (string) ($request->route('client') ?? $client ?? 'al-hikmah');

    return redirect('/client/' . $slug . '/admin/attendance/' . $schedule->id)
        ->with('success', 'Absensi tersimpan (' . now()->format('H:i') . ' WIB).');
}
}
