<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Str;
use App\Models\User;

class ForgotPasswordController extends Controller
{
    public function showForgotForm()
    {
        return view('auth.forgot-password'); //esta vista es la que contiene el formulario para ingresar el correo
    }

    public function sendCode(Request $request)
    {
        $request->validate(['email' => 'required|email|exists:users,email']); //aqui se valida que el email exista en la tabla users

        $email = $request->email; // Obtener el correo del formulario
        $code = Str::random(6); // Código de 6 caracteres

        // Guardar código en cache por 10 minutos
        Cache::put('reset_code_' . $email, $code, 600);

        // Enviar correo
        Mail::to($email)->send(new \App\Mail\ResetPasswordCode($code));

        // Para demo en localhost, mostrar el código en sesión
        session(['reset_code' => $code, 'reset_email' => $email]);

        return redirect()->route('password.verify')->with('success', 'Código enviado a tu correo.'); //redirecciona a la ruta para verificar el codigo
    }

    public function showVerifyForm()
    {
        return view('auth.verify-code'); //esta vista es la que contiene el formulario para ingresar el codigo
    }

    public function verifyCode(Request $request)
    {
        $request->validate([
            'code' => 'required|string|size:6',
            'email' => 'required|email'
        ]);

        $email = $request->email;
        $code = $request->code;

        $cachedCode = Cache::get('reset_code_' . $email);

        if ($cachedCode && $cachedCode === $code) {
            // Código válido, permitir reset
            session(['verified_email' => $email]);
            Cache::forget('reset_code_' . $email);
            return redirect()->route('password.reset.form');
        }

        return back()->withErrors(['code' => 'Código inválido o expirado.']);
    }

    public function showResetForm()
    {
        if (!session('verified_email')) {
            return redirect()->route('password.forgot');
        }
        return view('auth.reset-password');
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'password' => 'required|min:6|confirmed',
        ]);

        $email = session('verified_email');
        $user = User::where('email', $email)->first();

        if ($user) {
            $user->update(['password' => bcrypt($request->password)]);
            session()->forget(['verified_email']);
            return redirect()->route('login')->with('success', 'Contraseña actualizada.');
        }

        return back()->withErrors(['error' => 'Usuario no encontrado.']);
    }
}
