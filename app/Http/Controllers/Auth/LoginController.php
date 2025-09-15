<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;

class LoginController extends Controller
{
    /*
    |--------------------------------------------------------------------------
    | Login Controller
    |--------------------------------------------------------------------------
    |
    | This controller handles authenticating users for the application and
    | redirecting them to your home screen. The controller uses a trait
    | to conveniently provide its functionality to your applications.
    |
    */

    use AuthenticatesUsers;

    /**
     * Where to redirect users after login.
     *
     * @var string
     */
    protected $redirectTo = '/home';

    /**
     * Create a new controller instance.
     *
     * @return void
     */
    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    /**
     * The user has been authenticated.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  mixed  $user
     * @return mixed
     */
    protected function authenticated(Request $request, $user)
    {
        // Log successful login
        Log::info('User logged in successfully', [
            'user_id' => $user->id,
            'user_name' => $user->name,
            'ip_address' => $request->ip(),
            'user_agent' => $request->userAgent()
        ]);

        // Ensure we redirect to home, not to any API endpoint
        $redirectTo = $this->redirectTo;
        
        // Log the redirect destination
        Log::info('Login redirect destination', [
            'user_id' => $user->id,
            'redirect_to' => $redirectTo
        ]);

        return redirect($redirectTo);
    }

    /**
     * Get the post-logout redirect path.
     *
     * @return string
     */
    public function redirectPath()
    {
        // Ensure we always redirect to home after login
        return $this->redirectTo;
    }
}
