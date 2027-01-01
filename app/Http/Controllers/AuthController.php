<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Student;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Laravel\Socialite\Facades\Socialite;

class AuthController extends Controller
{
    // Show login page
    public function showLogin()
    {
        return view('auth.login');
    }

    // Show registration page
    public function showRegister()
    {
        return view('auth.register');
    }

    // Register student using email and password
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8'],
            'terms' => ['accepted'],
        ]);

        $user = DB::transaction(function () use ($validated) {

            $user = User::create([
                'name' => $validated['name'],
                'email' => $validated['email'],
                'password' => Hash::make($validated['password']),
            ]);

            Student::create([
                'user_id' => $user->id,
                'student_id' => 'STU-' . str_pad(
                    $user->id, 5, '0', STR_PAD_LEFT
                ),
            ]);

            return $user;
        });

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('student.dashboard');
    }

    // Login using email and password
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (!Auth::attempt($credentials)) {
            throw ValidationException::withMessages([
                'email' => 'The provided email or password is incorrect.',
            ]);
        }

        $request->session()->regenerate();

        if (Auth::user()->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    // Send user to Google login
    public function redirectToGoogle()
    {
        return Socialite::driver('google')
            ->scopes(['openid', 'email', 'profile'])
            ->redirect();
    }

    // Handle response from Google
    public function handleGoogleCallback()
    {
        $googleUser = Socialite::driver('google')->user();

        $email = $googleUser->getEmail();
        $googleId = $googleUser->getId();

        // Only accept verified Google email addresses
        if (
            !$email ||
            !in_array($googleUser->user['email_verified'] ?? false, [true, 'true', 1, '1'], true)
        ) {
            return redirect()->route('login')
                ->withErrors(['email' => 'Please use a verified Google account.']);
        }

        $user = DB::transaction(function () use ($googleUser, $email, $googleId) {

            // Find an account already connected to this Google ID
            $user = User::where('google_id', $googleId)->first();

            if ($user) {
                return $user;
            }

            // Check whether this email already has an account
            $user = User::where('email', $email)->first();

            if ($user) {

                // Do not connect a different Google account
                if ($user->google_id) {
                    return null;
                }

                // Link the verified Google account
                $user->google_id = $googleId;
                $user->save();

                return $user;
            }

            // Create a new student account
            $user = User::create([
                'name' => $googleUser->getName() ?? 'Student',
                'email' => $email,
                'password' => Hash::make(Str::random(40)),
            ]);

            $user->google_id = $googleId;
            $user->save();

            Student::create([
                'user_id' => $user->id,
                'student_id' => 'STU-' . str_pad(
                    $user->id, 5, '0', STR_PAD_LEFT
                ),
            ]);

            return $user;
        });

        if (!$user) {
            return redirect()->route('login')
                ->withErrors(['email' => 'This email is connected to another Google account.']);
        }

        Auth::login($user);
        request()->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        return redirect()->route('student.dashboard');
    }

    // Logout
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
