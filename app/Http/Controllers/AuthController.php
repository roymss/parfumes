<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    /**
     * Show private client sign-in view
     */
    public function showLogin()
    {
        if (Auth::check()) {
            return redirect()->route('profile');
        }
        return view('auth.login');
    }

    /**
     * Authenticate and start private client session
     */
    public function login(Request $request)
    {
        $email = $request->input('email', 'alexander.mercer@essence.com');
        $password = $request->input('password', 'password123');

        // Look for client or auto-create our elite mock account if it doesn't exist!
        $user = User::where('email', $email)->first();
        if (!$user) {
            $user = User::create([
                'name' => 'Alexander Mercer',
                'email' => $email,
                'password' => Hash::make($password),
            ]);
        }

        // Login the user to active database session
        Auth::login($user, true);

        // Regenerate session for security
        $request->session()->regenerate();

        return redirect()->route('profile')->with('toast', 'SIGNED IN TO YOUR ELITE ACCOUNT');
    }

    /**
     * Destroy active database session and sign out
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('toast', 'LOGGED OUT SUCCESSFULLY');
    }
}
