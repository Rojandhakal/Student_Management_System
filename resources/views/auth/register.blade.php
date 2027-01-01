<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Student Portal - Sign Up</title>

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
            Already got an account?
            <a href="{{ route('login') }}">Log in</a>
        </div>

        <div class="form-content">

            <h2>Create Account</h2>
            <p class="subtitle">Join the Student Portal and get started.</p>

            <!-- Validation errors -->
            @if ($errors->any())
                <div class="error-list">
                    @foreach ($errors->all() as $error)
                        <p>{{ $error }}</p>
                    @endforeach
                </div>
            @endif

            <form action="{{ route('register.submit') }}" method="POST">
                @csrf

                

                <!-- Name -->
                <div class="field">
                    <label for="name">Full Name</label>
                    <input
                        type="text"
                        name="name"
                        id="name"
                        placeholder="Enter your full name"
                        value="{{ old('name') }}"
                        required
                    >
                </div>

                <!-- Email -->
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

                <!-- Password -->
                <div class="field">
                    <label for="password">Password</label>

                    <div class="password-wrapper">
                        <input
                            type="password"
                            name="password"
                            id="password"
                            placeholder="Create a password"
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

                <!-- Terms -->
                <div class="terms">
                    <input
                        type="checkbox"
                        name="terms"
                        id="terms"
                        value="1"
                        required
                    >

                    <label for="terms">
                        I agree to the Terms and Conditions
                    </label>
                </div>

                <button type="submit" class="submit-btn">
                    Create my account
                </button>

            </form>

            <div class="divider">OR</div>

            <a href="{{ url('/auth/google') }}" class="google-btn">
                <img
                    src="https://www.gstatic.com/firebasejs/ui/2.0.0/images/auth/google.svg"
                    alt="Google"
                >
                Sign up with Google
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
