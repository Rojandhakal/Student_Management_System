
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>@yield('title', 'Student Portal')</title>

    <link rel="stylesheet" href="{{ asset('css/student.css') }}">
</head>
<body>

    <div class="student-layout">

        <!-- Left Navigation -->
        <aside class="sidebar">

            <div class="sidebar-logo">
                Student Portal
            </div>

            <nav class="sidebar-menu">

                <a href="{{ route('student.dashboard') }}"
                   class="{{ request()->routeIs('student.dashboard') ? 'active' : '' }}">
                    Dashboard
                </a>

                <a href="{{ url('/student/courses') }}"
                   class="{{ request()->is('student/courses*') ? 'active' : '' }}">
                    My Courses
                </a>

                <a href="{{ url('/student/mark-attendance') }}"
                   class="{{ request()->is('student/mark-attendance') ? 'active' : '' }}">
                    Mark Attendance
                </a>

                <a href="{{ url('/student/attendance') }}"
                   class="{{ request()->is('student/attendance') ? 'active' : '' }}">
                    My Attendance
                </a>

                <a href="{{ url('/student/grades') }}"
                   class="{{ request()->is('student/grades') ? 'active' : '' }}">
                    My Grades
                </a>

                <a href="{{ url('/student/profile') }}"
                   class="{{ request()->is('student/profile') ? 'active' : '' }}">
                    My Profile
                </a>

                <form action="{{ route('logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="logout-link">
                        Logout
                    </button>
                </form>

            </nav>

        </aside>

        <!-- Main Page Content -->
        <main class="main-content">
            @yield('content')
        </main>

    </div>

</body>
</html>
