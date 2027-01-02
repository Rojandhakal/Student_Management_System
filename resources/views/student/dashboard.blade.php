@extends('student.layouts.app')

@section('title', 'Student Dashboard')

@section('content')

@php
    $user = auth()->user();
    $student = $user->student;
@endphp

<h1 class="page-title">Welcome, {{ $user->name }}</h1>

<!-- Student Information -->
<div class="panel panel-mint student-info">

    <div class="student-avatar">
        {{ strtoupper(substr($user->name, 0, 2)) }}
    </div>

    <div>
        <strong>{{ $user->name }}</strong>,
        {{ $student?->student_id ?? 'Student ID not assigned' }}
    </div>

</div>

<!-- Motivational Quote -->
<div class="panel panel-cream">

    <h3>Motivational quote</h3>

    <p>Your quote could not be loaded.</p>

    <button type="button" class="primary-button">
        New quote
    </button>

</div>

<!-- Statistics -->
<div class="stats-grid">

    <div class="stat-card">
        <p>Enrolled courses</p>
        <h2>{{ $enrolledCoursesCount ?? 0 }}</h2>
    </div>

    <div class="stat-card">
        <p>Attendance</p>
        <h2>{{ $attendancePercentage ?? 0 }}%</h2>
    </div>

    <div class="stat-card">
        <p>Average grade</p>
        <h2>{{ $averageGrade ?? 0 }}%</h2>
    </div>

</div>

<!-- Today's Classes -->
<div class="panel panel-mint table-panel">

    <h3>Today's classes</h3>

    <div class="table-wrapper">

        <table>
            <thead>
                <tr>
                    <th>Course</th>
                    <th>Time</th>
                    <th>Attendance</th>
                </tr>
            </thead>

            <tbody>

                @forelse($todayClasses ?? [] as $class)

                    <tr>
                        <td>{{ $class->course_name }}</td>

                        <td>
                            {{ $class->start_time }} to
                            {{ $class->end_time }}
                        </td>

                        <td>
                            <span class="status status-{{ strtolower(str_replace(' ', '-', $class->attendance_status)) }}">
                                {{ $class->attendance_status }}
                            </span>
                        </td>
                    </tr>

                @empty

                    <tr>
                        <td colspan="3">No classes scheduled for today.</td>
                    </tr>

                @endforelse

            </tbody>
        </table>

    </div>

</div>

<!-- Quick Links -->
<div class="action-buttons">

    <a href="{{ url('/student/mark-attendance') }}" class="primary-button">
        Mark attendance
    </a>

    <a href="{{ url('/student/courses') }}" class="primary-button">
        My courses
    </a>

    <a href="{{ url('/student/grades') }}" class="primary-button">
        My grades
    </a>

</div>

@endsection
