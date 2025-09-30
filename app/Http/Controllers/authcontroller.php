<?php

namespace App\Http\Controllers;

use App\Mail\OtpMail;
use App\Models\User;
use Illuminate\Auth\Events\PasswordReset;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Password;
use Illuminate\Support\Str;

class authcontroller extends Controller
{
    public function loginview() 
    {
        try {
            if (Auth::check()) {
            return back();
            }
            return view('layouts.auth.login');

        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function login(Request $request)
    {
        try {
                $credentials = $request->validate([
                'email' => ['required', 'email'],
                'password' => ['required'],
            ]);

            // Hanya set cookie JIKA remember me dicentang
            $response = null;

        if (Auth::attempt($credentials, $request->has('remember'))) {
            $request->session()->regenerate();
            
            if ($request->has('remember')) {
                $cookieEmail = cookie('remember_email', $request->email, 60*24*30, '/', null, false, false);
                $cookiePass = cookie('remember_pass', $request->password, 60*24*30, '/', null, false, false);
                $response = redirect()->intended('/dashboard')->withCookie($cookieEmail, $cookiePass);
            } else {
                // Hapus cookie jika tidak dicentang
                $response = redirect()->intended('/dashboard')->withoutCookie('remember_email', 'remember_pass');
            }
            
            return $response;
        }

        return back()->withErrors(['email' => 'Invalid credentials']);
            return back()->withErrors([
                'email' => 'The provided credentials do not match our records.',
            ])->onlyInput('email');

        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function logout(Request $request) 
    {
        try {
            Auth::logout();
    
            $request->session()->invalidate();
    
            $request->session()->regenerateToken();
    
            return redirect('/login')->with('success', ' kamu berhasil logout');

        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function registerview()
    {
        try {
                if (Auth::check()) {
                return back();
            }
            return view('layouts.auth.registrasi');

        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function registrationSubmit() 
    {
        return view('layouts.pages.auth.registrasi');
    }

    public function registerstore(Request $request)
    {
        $validated = $request->validate([
            "name" => "required|min:3",
            "email" => "required|email|unique:users",
            "password" => "required|string|regex:/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/" //aturan: minimal 8 karakter, mengandung huruf besar dan angka
         ], [
            "name.required" => "nama harus diisi!",
            "email.required" => "email harus diisi!",
            "password.required" => "pasword harus sesuai dgn aturan!",
         ]);
   
         try {
            $user = User::create($validated);
            Auth::login($user);
            
            return redirect('/dashboard')->with('success', 'berhasil mendaftar');
         } catch (\Throwable $th) {
            throw $th;
         }
         
    }

    public function   forget_pass() 
    {
        return view('auth.forgot-password');
    }

    public function handle_forget(Request $request)
    {
        try {
            $request->validate(['email' => 'required|email']);
 
            $status = Password::sendResetLink(
                $request->only('email')
            );
    
            return $status === Password::ResetLinkSent
                ? back()->with(['status' => __($status)])
                : back()->withErrors(['email' => __($status)]);

        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function reset_pass(string $token)
    {
        return view('auth.reset-password', ['token' => $token]);
    }
    
    public function handle_reset(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => 'required|min:8|confirmed',
        ]);
        
        try {
            $status = Password::reset(
            $request->only('email', 'password', 'password_confirmation', 'token'),
            function (User $user, string $password) {
                $user->forceFill([
                    'password' => Hash::make($password)
                ])->setRememberToken(Str::random(60));
    
                $user->save();
    
                event(new PasswordReset($user));
            }
        );
    
        return $status === Password::PasswordReset
            ? redirect('/login')->with('status', __($status))->with('success',  'password berhasil diubah')
            : back()->withErrors(['email' => [__($status)]]);

        } catch (\Throwable $th) {
            throw $th;
        }
    
    }

    public function sendOtp(Request $request)
    {
        $request->validate([
            'name' => 'required',
            'email' => 'required|email|unique:users',
            'password' => 'required|string|regex:/^(?=.*[A-Z])(?=.*[0-9]).{8,}$/' //aturan: minimal 8 karakter, mengandung huruf besar dan angka
        ], [
            "name.required" => "nama harus diisi!",
            "email.required" => "email harus diisi!",
            "password.required" => "pasword harus sesuai dgn aturan!",
        ]);

        try {
            // Generate OTP
            $otp = rand(100000, 999999);
            $otpExpires = now()->addMinutes(10);

            // Simpan sementara data user + OTP di SESSION
            $request->session()->put('otp_data', [
                'name' => $request->name,
                'email' => $request->email,
                'password' => bcrypt($request->password),
                'otp' => $otp,
                'otp_expires_at' => $otpExpires
            ]);

            // Kirim OTP via Email
            Mail::to($request->email)->send(new OtpMail($otp));

            // Redirect ke halaman verifikasi
            return redirect()->route('verify.otp.form')->with([
                'email' => $request->email,
                'success' => 'OTP dikirim! Cek email Anda.'
            ]);
        } catch (\Throwable $th) {
            throw $th;
        }
        
    }

    public function showVerifyOtpForm()
    {
        try {
            if (!session('email')) {
                return view('auth.verify-otp')->with('error', 'Sesi telah berakhir atau tidak valid. Silakan melakukan registrasi ulang.');
            }
        
            // Jika ada session email, tampilkan halaman verifikasi biasa
            return view('auth.verify-otp');

        } catch (\Throwable $th) {
            throw $th;
        }  
        
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'otp' => 'required|digits:6'
        ]);

        $otpData = $request->session()->get('otp_data');

        if (!$otpData) {
            $request->session()->forget('otp_data');
            // PASTIKAN ADA RETURN di depan redirect
            return redirect()->route('login')->with('error', 'Sesi tidak valid.');
        }

        if ($otpData['otp'] != $request->otp) {
            // PASTIKAN ADA RETURN di depan back
            return back()->withErrors(['otp' => 'OTP tidak valid!']);
        }

        if (now() > $otpData['otp_expires_at']) {
            $request->session()->forget('otp_data');
            // PASTIKAN ADA RETURN di depan back
            return back()->with('error', 'OTP kadaluarsa!');
        }

        try {
            $user = User::create([
                'name' => $otpData['name'],
                'email' => $otpData['email'],
                'password' => $otpData['password'], // Pastikan sudah di-hash!
                'email_verified_at' => now()
            ]);

            $request->session()->forget('otp_data');
            Auth::login($user, true);

            // PASTIKAN ADA RETURN di depan redirect
            return redirect('/dashboard')->with('success', 'Registrasi berhasil!');

        } catch (\Exception $e) {
            $request->session()->forget('otp_data');
            // PASTIKAN ADA RETURN di depan redirect
            return redirect()->route('registrasi')->with('error', 'Terjadi kesalahan.');
        }
    }
}