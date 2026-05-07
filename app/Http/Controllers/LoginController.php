<?php


namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Http\Requests\LoginRequest;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    // login page
    public function index()
    {
        return view('auth.login');
    }

    // login submit
    public function login(LoginRequest $request)
    {
        $credentials = $request->validated();

        if (Auth::attempt($credentials)) {

            $request->session()->regenerate();

            return redirect()
                ->route('employee.index')
                ->with('success', 'Login successful');
        }

        return redirect()
            ->back()
            ->withInput()
            ->with('error', 'Invalid email or password');
    }

    // logout
    public function logout()
    {
        Auth::logout();

        // request()->session()->invalidate();

        // request()->session()->regenerateToken();

        return redirect()->to('/')
            ->with('success', 'Logout successful');
    }
}