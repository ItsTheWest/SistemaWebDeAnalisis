<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;

class PasswordController extends Controller
{
    public function update(Request $request)
    {
        Log::info('Iniciando el proceso de actualización de contraseña.');

        $request->validate([
            'email' => 'required|email',
            'secret_answer' => 'required',
            'new_password' => 'required|min:8',
        ]);

        $user = User::where('email', $request->email)->first();

        if (!$user) {
            Log::warning('Correo no registrado: ' . $request->email);
            return back()->withErrors(['email' => 'El correo no está registrado.']);
        }

        if ($user->secret_answer !== $request->secret_answer) {
            Log::warning('Respuesta secreta incorrecta para el usuario: ' . $request->email);
            return back()->withErrors(['secret_answer' => 'La respuesta a la pregunta secreta es incorrecta.']);
        }

        // Verificar si la nueva contraseña es igual a la actual
        if (Hash::check($request->new_password, $user->password)) {
            Log::warning('La nueva contraseña es igual a la anterior para el usuario: ' . $request->email);
            return back()->withErrors(['new_password' => 'La nueva contraseña no puede ser igual a la anterior.']);
        }

        // Encriptar la nueva contraseña antes de guardarla
        $user->password = Hash::make($request->new_password);
        $user->save();

        Log::info('Contraseña actualizada correctamente para el usuario: ' . $request->email);

        return redirect()->route('login')->with('status', 'Contraseña actualizada correctamente.');
    }
}