<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Foundation\Auth\AuthenticatesUsers;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\User;
use App\Models\Empleado;

class LoginController extends Controller
{
    use AuthenticatesUsers;

    protected $redirectTo = '/home';

    public function __construct()
    {
        $this->middleware('guest')->except('logout');
        $this->middleware('auth')->only('logout');
    }

    protected function loggedOut(Request $request)
    {
        return redirect('/urlInicioSesion');
    }

    // Sobrescribir el método attemptLogin
    protected function attemptLogin(Request $request)
    {
        // Intentar autenticar al usuario
        if (Auth::attempt($this->credentials($request), $request->filled('remember'))) {
            // Obtener el usuario autenticado
            $user = Auth::user();
            // Obtener el empleado asociado al usuario
            $empleado = Empleado::where('Correo', $user->email)->first();

            // Verificar si el empleado está activo
            if ($empleado && $empleado->Activo == 1) {
                return true;
            } else {
                // Cerrar la sesión si el empleado no está activo
                Auth::logout();
                return false;
            }
        }

        return false;
    }

    // Método para obtener las credenciales del request
    protected function credentials(Request $request)
    {
        return $request->only('email', 'password');
    }
}
