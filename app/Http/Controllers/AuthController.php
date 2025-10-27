<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;
use Illuminate\Http\RedirectResponse; // Añadido para tipificar las redirecciones

class AuthController extends Controller
{
    // Muestra la vista de login (Asumida ya que existe la ruta)
    public function showLogin()
    {
        return view('auth.login');
    }

    // Muestra la vista de registro (Asumida ya que existe la ruta)
    public function showRegister()
    {
        return view('auth.register');
    }
    
    /**
     * Maneja el registro de nuevos usuarios y redirige.
     */
    public function register(Request $request): RedirectResponse
    {
        $request->validate([
            'nombre' => 'required|string|max:255',
            // Asegúrate de usar el nombre de tabla correcto, aquí asumimos 'users'
            'email' => 'required|string|email|max:255|unique:users', 
            // 'confirmed' valida que exista 'password_confirmation' y coincida
            'password' => 'required|string|min:8|confirmed', 
            'telefono' => 'nullable|string|max:20',
            // Se asumen estos campos requeridos de la vista de registro
            'direccion' => 'required|string|max:255',
            'ciudad' => 'required|string|max:255',
            'codigo_postal' => 'required|string|max:10',
            'pais' => 'nullable|string|max:100',
        ]);

        $user = User::create([
            'nombre' => $request->nombre,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'telefono' => $request->telefono,
            'direccion' => $request->direccion,
            'ciudad' => $request->ciudad,
            'codigo_postal' => $request->codigo_postal,
            'pais' => $request->pais,
            'rol' => 'cliente'
        ]);

        // Iniciar sesión automáticamente después del registro
        Auth::login($user);

        // Redirigir al home con mensaje de éxito
        return redirect()->route('home')->with('success', '¡Registro exitoso! Bienvenido a PetShop.');
    }

    /**
     * Intenta loguear al usuario y redirige.
     */
    public function login(Request $request): RedirectResponse
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required'
        ]);

        $credentials = $request->only('email', 'password');

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();

            // Redirigir al home después del login
            return redirect()->route('home')->with('success', '¡Bienvenido de vuelta!');
        }

        // Si falla la autenticación, lanza excepción de validación
        throw ValidationException::withMessages([
            'email' => ['Las credenciales proporcionadas son incorrectas.'],
        ]);
    }

    /**
     * Cierra la sesión del usuario y redirige al home.
     * 🔑 SOLUCIÓN AL PROBLEMA DE REDIRECCIÓN
     */
    public function logout(Request $request): RedirectResponse
    {
        // 1. Cerrar la sesión (usando el guardia web por defecto)
        Auth::guard('web')->logout();

        // 2. Invalidar la sesión actual (por seguridad)
        $request->session()->invalidate();

        // 3. Regenerar el token CSRF (por seguridad)
        $request->session()->regenerateToken();

        // 4. Redirigir a la ruta principal ('home').
        // Se usa redirect('/') para asegurar que se vaya a la URL raíz.
        return redirect('/')->with('success', 'Sesión cerrada correctamente.');
        
        // 🚨 SI ESTO NO FUNCIONA, EL PROBLEMA NO ESTÁ AQUÍ.
        // 🚨 Revisa el archivo app/Http/Middleware/RedirectIfAuthenticated.php 
        // 🚨 o la definición del middleware en routes/web.php.
        // 🚨 Alguna parte de tu código está protegiendo la URL raíz ('/') con un
        // 🚨 middleware de autenticación, forzando la redirección a /login si no hay sesión.
        // 🚨 Asegúrate de que tu ruta: Route::get('/', [HomeController::class, 'index'])->name('home');
        // 🚨 NO tenga el middleware 'auth'.
    }

    /**
     * Obtiene los datos del usuario logueado (típico para API, se mantiene).
     */
    public function user(Request $request)
    {
        return response()->json($request->user());
    }
}
