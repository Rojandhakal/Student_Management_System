<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Login</title>

    <link rel="stylesheet" href="{{ asset('css/auth.css') }}">
</head>
<body>

<div class="container">

    <!-- Left section -->
    <div class="left-panel">
        <h1>Student Portal</h1>

        <p>Your journey to success starts here. Manage your studies and academic progress in one place.</p>

        <img src="{{ asset('images/students.png') }}" class="illustration" alt="Students">

        <p>Learn today. Lead tomorrow.</p>
    </div>

    <!-- Right section -->
    <div class="right-panel">

        <div class="top-link">
            Don't have an account?
            <a href="{{ route('register') }}">Sign up</a>
        </div>

        <div class="form-content">

            <h2>Welcome Back!</h2>
            <p class="subtitle">Please enter your details to log in.</p>

            <!-- Validation errors -->
            @if ($errors->any())
                <div class="error-list">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('login.submit') }}" method="POST">
                @csrf

                <div class="field">
                    <label for="email">Email Address</label>
                    <input
                        type="email"
                        name="email"
                        id="email"
                        placeholder="Enter your email"
                        value="{{ old('email') }}"
                        required
                    >
                </div>

                <div class="field">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Enter your password"
                            required
                        >

                        <button
                            type="button"
                            class="show-password"
                            onclick="togglePassword()"
                        >
                            SHOW
                        </button>
                    </div>
                </div>

                <button type="submit" class="submit-btn">
                    Log in
                </button>
            </form>

            <div class="divider">OR</div>

            <a href="{{ url('/auth/google') }}" class="google-btn">
                <img
                    src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                    alt="Google"
                >
                Continue with Google
            </a>

        </div>
    </div>

</div>

<script>
    function togglePassword() {
        const password = document.getElementById('password');
        const button = document.querySelector('.show-password');

        if (password.type === 'password') {
            password.type = 'text';
            button.textContent = 'HIDE';
        } else {
            password.type = 'password';
            button.textContent = 'SHOW';
        }
    }
</script>

</body>
</html>
