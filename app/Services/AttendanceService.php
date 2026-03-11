<?php

namespace App\Services;

use App\Models\Attendance;
use App\Models\Student;
use App\Models\SchoolClass;
use Illuminate\Support\Collection;
use Carbon\Carbon;

class AttendanceService
{
    public function recordAttendance(array $data): Attendance
    {
        return Attendance::updateOrCreate(
            [
                'student_id' => $data['student_id'],
                'date' => $data['date'],
            ],
            [
                'school_id' => $data['school_id'],
                'branch_id' => $data['branch_id'] ?? null,
                'class_id' => $data['class_id'],
                'recorded_by' => $data['recorded_by'] ?? auth()->id(),
                'status' => $data['status'],
                'check_in_time' => $data['check_in_time'] ?? null,
                'check_out_time' => $data['check_out_time'] ?? null,
                'notes' => $data['notes'] ?? null,
                'via_qr' => $data['via_qr'] ?? false,
            ]
        );
    }

    public function recordBulkAttendance(int $classId, string $date, array $attendanceData): Collection
    {
        $records = collect();
        foreach ($attendanceData as $data) {
            $records->push($this->recordAttendance(array_merge($data, [
                'class_id' => $classId,
                'date' => $date,
            ])));
        }
        return $records;
    }

    public function recordQrAttendance(string $qrCode): ?Attendance
    {
        $student = Student::where('qr_code', $qrCode)->first();
        if (!$student || !$student->class_id) {
            return null;
        }

        return $this->recordAttendance([
            'student_id' => $student->id,
            'school_id' => $student->school_id,
            'branch_id' => $student->branch_id,
            'class_id' => $student->class_id,
            'date' => now()->toDateString(),
            'status' => 'present',
            'check_in_time' => now()->toTimeString(),
            'via_qr' => true,
        ]);
    }

    public function getClassAttendance(int $classId, string $date): Collection
    {
        return Attendance::where('class_id', $classId)
            ->where('date', $date)
            ->with('student.user')
            ->get();
    }

    public function getAttendanceStats(int $classId, ?string $startDate = null, ?string $endDate = null): array
    {
        $query = Attendance::where('class_id', $classId);
        if ($startDate) $query->where('date', '>=', $startDate);
        if ($endDate) $query->where('date', '<=', $endDate);

        $total = $query->count();
        $present = (clone $query)->where('status', 'present')->count();
        $absent = (clone $query)->where('status', 'absent')->count();
        $late = (clone $query)->where('status', 'late')->count();
        $excused = (clone $query)->where('status', 'excused')->count();

        return [
            'total' => $total,
            'present' => $present,
            'absent' => $absent,
            'late' => $late,
            'excused' => $excused,
            'attendance_rate' => $total > 0 ? round((($present + $late) / $total) * 100, 2) : 0,
        ];
    }
}
