<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;

class HomeController extends Controller
{
    // Home Page
    public function index()
    {
        return view('home.index');
    }

    // Login Page
    public function loginPage()
    {
        return view('auth.login');
    }

    // Signup Page
    public function signup()
    {
        return view('auth.signup');
    }

    // forget password page
     public function forgetPassword()
     {
         return view('home.forgetpassword');
     }

      public function sendResetLink(Request $request)
      {
          $request->validate([
              'email' => 'required|email|exists:users,email',
          ]);

          $otp = rand(100000, 999999);

          DB::table('password_reset_tokens')->updateOrInsert(
              ['email' => $request->email],
              [
                  'email' => $request->email,
                  'token' => $otp,
                  'created_at' => now(),
              ]
          );

          Mail::to($request->email)->send(new OtpMail($otp));

          return response()->json([
              'status' => true,
              'message' => 'Please Enter Valid email.',
          ], 400);
      }

public function verifyOtp(Request $request)
{
    $request->validate([
        'email' => 'required|email',
        'otp' => 'required|digits:6',
    ]);

    $record = DB::table('password_reset_tokens')
        ->where('email', $request->email)
        ->where('token', $request->otp)
        ->first();

    if (! $record) {
        return response()->json([
            'status' => true,
            'message' => 'Invalid OTP.',
        ], 400);
    }

    return response()->json([
        'status' => true,
        'message' => 'Verify otp successfully.',
    ]);

    // return redirect()->route('password-reset-page', [
    //     '' => $request->email,
    // ]);
}

public function showPasswordResetPage(Request $request)
{
    return view('auth.reset-password', [
        'email' => $request->email,
    ]);
}

public function updatePassword(Request $request)
{
    $request->validate([
        'email' => 'required|email|exists:users,email',
        'password' => 'required|min:6|confirmed',
    ]);

    $user = User::where('email', $request->email)->first();

    if (! $user) {
        return back()->with('error', 'User not found.');
    }

    $user->password = Hash::make($request->password);
    $user->save();

    // OTP session remove
    session()->forget('otp');
    session()->forget('email');

    return redirect()->route('login');
}

   public function register(Request $request)
   {
       $request->validate([
           'name' => 'required',
           'email' => 'required|email|unique:users',
           'phone' => 'required|unique:users',
           'password' => 'required|min:6',
       ]);

       $otp = rand(100000, 999999);

       $user = User::create([
           'name' => $request->name,
           'email' => $request->email,
           'phone' => $request->phone,
           'password' => bcrypt($request->password),
           'otp' => $otp,
           'otp_expire_at' => now()->addMinutes(10),
           'is_verified' => 0,
           'usertype' => 'user',
       ]);

       session(['email' => $user->email]);

       Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
           $message->to($user->email)
                   ->subject('Email Verification OTP');
       });

       return redirect()->route('otp.form');
   }

    // Login User

        // public function login(Request $request)
        // {
        //     $request->validate([
        //         'email' => 'required|email',
        //         'password' => 'required',
        //     ]);

        //     // First attempt login
        //     if (Auth::attempt(['email' => $request->email, 'password' => $request->password], $request->has('remember'))) {
        //         $request->session()->regenerate();
        //         $user = Auth::user();

        //         if ($user->is_verified != 1) {
        //             $otp = rand(100000, 999999);
        //             $user->otp = $otp;
        //             $user->save();
        //             Auth::logout();
        //             session(['email' => $user->email]);
        //             Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
        //                 $message->to($user->email)
        //                         ->subject('Email Verification OTP');
        //             });

        //             return redirect()->route('otp.form')->with('error', 'Please verify your email first');
        //         }

        //         // 🔥 Role based redirect
        //         if ($user->usertype == 'admin') {
        //             return redirect()->route('admin.dashboard');
        //         }

        //         return redirect()->route('home');
        //     }

        //     return back()->withErrors([
        //         'email' => 'Invalid Email',
        //         'password' => 'Inavalid Password',
        //     ])->withInput();
        // }

        public function login(Request $request)
        {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);

            $user = User::where('email', $request->email)->first();

            // Email not found
            if (! $user) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid Email.',
                ], 404);
            }

            // Password incorrect
            if (! Hash::check($request->password, $user->password)) {
                return response()->json([
                    'status' => false,
                    'message' => 'Invalid Password.',
                ], 401);
            }

            Auth::login($user, $request->has('remember'));
            $request->session()->regenerate();

            // Email verification
            if ($user->is_verified != 1) {
                $otp = rand(100000, 999999);
                $user->otp = $otp;
                $user->save();

                Auth::logout();

                session(['email' => $user->email]);

                Mail::raw("Your OTP is: $otp", function ($message) use ($user) {
                    $message->to($user->email)
                            ->subject('Email Verification OTP');
                });

                return response()->json([
                    'status' => false,
                    'message' => 'Please verify your email first.',
                    'redirect' => route('otp.form'),
                ], 403);
            }

            // Role based redirect
            $redirect = $user->usertype == 'admin' ? route('admin.dashboard')
                : route('home');

            return response()->json([
                'status' => true,
                'message' => 'Login successful.',
                'redirect' => $redirect,
            ]);
        }

    // Logout
  public function logout(Request $request)
{
    try {

        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return response()->json([
            'status' => true,
            'message' => 'You have been logged out successfully.',
            'redirect' => route('login'),
        ]);

    } catch (\Exception $e) {

        return response()->json([
            'status' => false,
            'message' => 'Logout failed.',
        ], 500);

    }
}

public function showOtpForm(Request $request)
{
    return view('home.otp', [
        'email' => $request->email,
    ]);
}

// otp send function

// public function verifyRegisterOtp(Request $request)
// {
//     $request->validate([
//         'email' => 'required|email',
//         'otp' => 'required',
//     ]);

//     $user = User::where('email', $request->email)->first();

//     if (! $user) {
//         return back()->with('error', 'User not found');
//     }

//     if ($user->is_verified == 1) {
//         return redirect('/login')->with('success', 'Already verified');
//     }

//     if ($user->otp != $request->otp) {
//         return back()->with('error', 'Invalid OTP');
//     }

//     if (Carbon::now()->gt($user->otp_expire_at)) {
//         return back()->with('error', 'OTP expired');
//     }

//     $user->update([
//         'is_verified' => 1,
//         'otp' => null,
//         'otp_expire_at' => null,
//         'email_verified_at' => now(),
//     ]);

//     $request->session()->regenerate();
//     Auth::login($user);

//     if ($user->usertype == 'admin') {
//         return redirect()->route('admin.dashboard');
//     }

//     return redirect()->route('home');

//     // return redirect('/login')->with('success', 'Email verified successfully');
// }

public function verifyRegisterOtp(Request $request)
{
    $request->validate([
        'otp' => 'required|digits:6',
    ]);

    $user = User::where('email', session('email'))->first();

    if (! $user) {
        return back()->with('error', 'User not found.');
    }

    if ($user->otp != $request->otp) {
        return back()->with('error', 'Invalid OTP.');
    }

    if (now()->gt($user->otp_expire_at)) {
        return back()->with('error', 'OTP has expired.');
    }

    $user->update([
        'is_verified' => 1,
        'otp' => null,
        'otp_expire_at' => null,
    ]);

    session()->forget('email');

    return redirect()->route('login')
        ->with('success', 'Registration completed successfully.');
}
}
