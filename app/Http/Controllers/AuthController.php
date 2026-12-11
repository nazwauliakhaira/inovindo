<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{

    /*
    |--------------------------------------------------------------------------
    | HALAMAN LOGIN
    |--------------------------------------------------------------------------
    */

    public function loginPage()
    {
        return view('auth.login');
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES LOGIN
    |--------------------------------------------------------------------------
    */

    public function login(Request $request)
    {
        // Validasi input
        $credentials = $request->validate([
            'email' => [
                'required',
                'email',
            ],

            'password' => [
                'required',
            ],
        ]);


        // Coba login
        if (Auth::attempt($credentials)) {

            // Regenerate session untuk keamanan
            $request->session()->regenerate();


            // Ambil user yang login
            $user = Auth::user();


            // Jika Admin
            if ($user->role === 'admin') {

                return redirect()
                    ->route('admin.dashboard')
                    ->with('success', 'Selamat datang Admin!');

            }


            // Jika Mahasiswa
            if ($user->role === 'mahasiswa') {

                return redirect()
                    ->route('mahasiswa.dashboard')
                    ->with('success', 'Selamat datang di Innovindo Academy!');

            }


            // Jika role tidak dikenal
            Auth::logout();

            return redirect()
                ->route('login')
                ->withErrors([
                    'email' => 'Role akun tidak valid.',
                ]);
        }


        // Login gagal
        return back()
            ->withErrors([
                'email' => 'Email atau password salah.',
            ])
            ->withInput($request->only('email'));
    }


    /*
    |--------------------------------------------------------------------------
    | HALAMAN REGISTER
    |--------------------------------------------------------------------------
    */

    public function registerPage()
    {
        return view('auth.register');
    }


    /*
    |--------------------------------------------------------------------------
    | PROSES REGISTER
    |--------------------------------------------------------------------------
    */

    public function register(Request $request)
    {
        // Validasi data
        $validated = $request->validate([

            'name' => [
                'required',
                'string',
                'max:255',
            ],

            'email' => [
                'required',
                'string',
                'email',
                'max:255',
                'unique:users,email',
            ],

            'password' => [
                'required',
                'string',
                'min:6',
                'confirmed',
            ],

            'role' => [
                'required',
                'in:admin,mahasiswa',
            ],

        ]);


        // Buat akun baru
        $user = User::create([

            'name' => $validated['name'],

            'email' => $validated['email'],

            'password' => Hash::make($validated['password']),

            'role' => $validated['role'],

        ]);


        // Setelah berhasil daftar,
        // langsung arahkan ke halaman login
        return redirect()
            ->route('login')
            ->with(
                'success',
                'Akun berhasil dibuat! Silakan login.'
            );
    }


    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */

    public function logout(Request $request)
    {
        Auth::logout();


        $request->session()->invalidate();

        $request->session()->regenerateToken();


        return redirect()
            ->route('login')
            ->with(
                'success',
                'Berhasil logout.'
            );
    }
}