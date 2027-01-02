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

    <h3>Motivational Quote</h3>

    <p id="quote-text">Loading motivational quote...</p>

    <p id="quote-author" class="quote-author"></p>

    <button type="button" id="new-quote-button" class="primary-button">
        New quote
    </button>

    <p id="quote-error" class="quote-error"></p>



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


<script>
    const quoteText = document.getElementById('quote-text');
    const quoteAuthor = document.getElementById('quote-author');
    const quoteError = document.getElementById('quote-error');
    const quoteButton = document.getElementById('new-quote-button');

    async function getQuote() {

        quoteText.textContent = 'Loading motivational quote...';
        quoteAuthor.textContent = '';
        quoteError.textContent = '';
        quoteButton.disabled = true;

        try {
            const response = await fetch(
                'https://dummyjson.com/quotes/random'
            );

            if (!response.ok) {
                throw new Error('Failed to get quote');
            }

            const data = await response.json();

            quoteText.textContent = '"' + data.quote + '"';
            quoteAuthor.textContent = '— ' + data.author;

        } catch (error) {

            quoteText.textContent = 'Could not load a quote.';
            quoteError.textContent = 'Please try again.';

        } finally {
            quoteButton.disabled = false;
        }
    }

    // Load a quote when the dashboard opens
    getQuote();

    // Load another quote when the button is clicked
    quoteButton.addEventListener('click', getQuote);
</script>


@endsection
