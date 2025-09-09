<?php

namespace App\Http\Controllers\Support;

use Illuminate\Http\Request;
use App\Services\DashBoardService;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Auth;
use App\Http\Requests\AdminLoginRequest;
use Illuminate\Foundation\Auth\ThrottlesLogins;

class AdminLoginController extends Controller
{
    use ThrottlesLogins;

    protected $dashboardService;

    public function __construct(DashBoardService $dashboardService)
    {
        $this->dashboardService = $dashboardService;
    }

    public function welcome()
    {
        return view('support/welcome');
    }

    public function login(AdminLoginRequest $request)
    {
        if ($this->hasTooManyLoginAttempts($request)) {
            $this->fireLockoutEvent($request);

            return $this->sendLockoutResponse($request);
        }

        if (Auth::guard('admin')->attempt($request->only('username', 'password'))) {
            $request->session()->regenerate();

            $this->clearLoginAttempts($request);

            return redirect()->intended('support/dashboard')
                ->with('success', 'Admin logged in successfully');
        }

        $this->incrementLoginAttempts($request);

        return back()->withErrors([
            'username' => 'Invalid credentials provided.',
        ]);
    }

    public function home()
    {
        $stats = $this->dashboardService->getAdminDashboardStats();

        return view('support/dashboard', compact('stats'));
    }

    public function logout(Request $request)
    {
        Auth::guard('admin')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('support.welcome')->with('success', 'Logged out successfully');
    }

    public function username()
    {
        return 'username';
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
