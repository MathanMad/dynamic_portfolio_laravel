<?php

namespace App\Http\Controllers\backend;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
     public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|min:6',
            'pin' => 'required|digits:4'
        ]);

        $user = User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'pin' => Hash::make($request->pin),
        ]);

        return response()->json([
            'status' => true,
            'message' => 'User registered successfully',
            'user' => $user
        ]);
    }

    // 🔐 LOGIN
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => 'required|email',
            'password' => 'required',
            'pin' => 'nullable|digits:4'
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            return redirect()->intended('/admin/dashboard');
        }

        return back()->withErrors([
            'email' => 'Invalid email or password',
        ]);
    }

    // 👤 GET AUTH USER
    public function me()
    {
        $user = Auth::user();

        return response()->json([
            'status' => true,
            'user' => $user
        ]);
    }

    // 🚪 LOGOUT
    public function logout()
    {
        Auth::logout();

        return response()->json([
            'status' => true,
            'message' => 'Logged out successfully'
        ]);
    }

    // 🔄 UPDATE PIN
    public function updatePin(Request $request)
    {
        $request->validate([
            'pin' => 'required|digits:4'
        ]);

        $user = Auth::user();
        $user->pin = Hash::make($request->pin);
        $user->save();

        return response()->json([
            'status' => true,
            'message' => 'PIN updated successfully'
        ]);
    }
}
