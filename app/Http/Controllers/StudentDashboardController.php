<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\DB;

class StudentDashboardController extends Controller
{
    public function index()
    {
        $student = DB::table('students')
            ->where('user_id', auth()->id())
            ->first();

        // Default dashboard values
        $enrolledCoursesCount = 0;
        $attendancePercentage = 0;
        $averageGrade = 0;
        $todayClasses = collect();

        // Get student information from the database
        if ($student) {

            $studentId = $student->id;
            $today = today()->toDateString();
            $currentTime = now()->format('H:i:s');

            // Count active enrolled courses
            $enrolledCoursesCount = DB::table('enrollments')
                ->where('student_id', $studentId)
                ->where('status', 'active')
                ->count();

            // Count classes that have finished
            $completedClasses = DB::table('class_schedules as cs')
                ->join('enrollments as e', 'cs.course_id', '=', 'e.course_id')
                ->where('e.student_id', $studentId)
                ->where('e.status', 'active')
                ->where(function ($query) use ($today, $currentTime) {
                    $query->where('cs.class_date', '<', $today)
                        ->orWhere(function ($query) use ($today, $currentTime) {
                            $query->where('cs.class_date', $today)
                                ->where('cs.end_time', '<=', $currentTime);
                        });
                });

            $totalClasses = (clone $completedClasses)->count();

            // Count Present and Late classes
            $attendedClasses = (clone $completedClasses)
                ->join('attendances as a', function ($join) use ($studentId) {
                    $join->on('a.class_schedule_id', '=', 'cs.id')
                        ->where('a.student_id', '=', $studentId);
                })
                ->whereIn('a.status', ['Present', 'Late'])
                ->count();

            // Calculate attendance percentage
            if ($totalClasses > 0) {
                $attendancePercentage = round(
                    ($attendedClasses / $totalClasses) * 100,
                    1
                );
            }

            // Calculate average grade percentage
            $gradeTotals = DB::table('grades')
                ->where('student_id', $studentId)
                ->selectRaw('
                    COALESCE(SUM(marks_obtained), 0) as total_marks,
                    COALESCE(SUM(total_marks), 0) as maximum_marks
                ')
                ->first();

            if ($gradeTotals->maximum_marks > 0) {
                $averageGrade = round(
                    ($gradeTotals->total_marks / $gradeTotals->maximum_marks) * 100,
                    1
                );
            }

            // Get today's classes
            $todayClasses = DB::table('class_schedules as cs')
                ->join('courses as c', 'cs.course_id', '=', 'c.id')
                ->join('enrollments as e', 'cs.course_id', '=', 'e.course_id')
                ->leftJoin('attendances as a', function ($join) use ($studentId) {
                    $join->on('a.class_schedule_id', '=', 'cs.id')
                        ->where('a.student_id', '=', $studentId);
                })
                ->where('e.student_id', $studentId)
                ->where('e.status', 'active')
                ->whereDate('cs.class_date', $today)
                ->select(
                    'cs.id',
                    'c.name as course_name',
                    'cs.start_time',
                    'cs.end_time',
                    'a.status as attendance_status'
                )
                ->orderBy('cs.start_time')
                ->get()
                ->map(function ($class) use ($currentTime) {

                    if ($class->attendance_status) {
                        // Use the saved attendance status
                        return $class;
                    }

                    // If the class has ended without attendance, show Absent
                    if ($currentTime >= $class->end_time) {
                        $class->attendance_status = 'Absent';
                    } else {
                        $class->attendance_status = 'Not marked';
                    }

                    return $class;
                });
        }

        return view('student.dashboard', compact(
            'student',
            'enrolledCoursesCount',
            'attendancePercentage',
            'averageGrade',
            'todayClasses'
        ));
    }
}