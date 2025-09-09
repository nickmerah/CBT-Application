<?php

namespace App\Http\Controllers\Student;

use Illuminate\Http\Request;
use App\Services\DashBoardService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\LoginRequest;
use Illuminate\Foundation\Auth\ThrottlesLogins;

class LoginController extends Controller
{
    use ThrottlesLogins;

    protected $dashboardService;

    public function __construct(DashBoardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function welcome()
    {
        return view('student/welcome');
    }

    public function login(LoginRequest $request)
    {
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if (Auth::attempt($request->only('registration_no', 'password'))) {
            $request->session()->regenerate();

            $this->clearLoginAttempts($request);

            return redirect()->intended('dashboard')
                ->with('success', 'Student logged in successfully');
        }

        $this->incrementLoginAttempts($request);

        return back()->withErrors([
            'username' => 'Invalid credentials provided.',
        ]);
    }

    public function home()
    {
        $stats = $this->dashboardService->getDashboardStats();

        return view('student/dashboard', compact('stats'));
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Logged out successfully');
    }

    public function username()
    {
        return 'registration_no';
    }

    protected function maxAttempts()
    {
        return 5;
    }

    protected function decayMinutes()
    {
        return 1;
    }
}
