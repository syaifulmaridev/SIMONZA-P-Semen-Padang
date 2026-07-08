<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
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
    public function loginProcess(Request $request)
    {
        $request->validate([
            'nik' => 'required|digits:16',
            'password' => 'required'
        ], [
            'nik.required' => 'NIK wajib diisi.',
            'nik.digits' => 'NIK harus tepat 16 digit angka.'
        ]);

        $credentials = [
            'nik' => $request->nik,
            'password' => $request->password
        ];

        if (Auth::attempt($credentials)) {

            $user = Auth::user();

            // Redirect sesuai role
            if ($user->hasRole('admin') || $user->hasRole('manager')) {
                return redirect()->route('admin.dashboard');
            }

            // Default ke dashboard user
            return redirect()->route('user.dashboard');
        }

        return back()->with('error', 'NIK atau Password salah!');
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
  public function registerProcess(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:255',

        'nik' => 'required|digits:16|unique:users,nik',

        'email' => 'required|email|unique:users,email',

        'password' => 'required|min:8|confirmed'
    ], [

        'name.required' => 'Nama wajib diisi.',

        'nik.required' => 'NIK wajib diisi.',
        'nik.digits' => 'NIK harus 16 digit.',
        'nik.unique' => 'NIK sudah terdaftar.',

        'email.required' => 'Email wajib diisi.',
        'email.email' => 'Format email tidak valid.',
        'email.unique' => 'Email sudah digunakan.',

        'password.required' => 'Password wajib diisi.',
        'password.min' => 'Password minimal 8 karakter.',
        'password.confirmed' => 'Konfirmasi password tidak cocok.'
    ]);

    $user = User::create([

        'name' => $request->name,

        'nik' => $request->nik,

        'email' => $request->email,

        'password' => Hash::make($request->password),

        // otomatis aktif
        'status' => 'approved'
    ]);

    /*
    |--------------------------------------------------------------------------
    | ROLE DEFAULT USER
    |--------------------------------------------------------------------------
    */

    $user->assignRole('user');

    return redirect()->route('login')->with(
        'success',
        'Register berhasil! Silakan login.'
    );
}
    /*
    |--------------------------------------------------------------------------
    | LOGOUT
    |--------------------------------------------------------------------------
    */
    public function logout()
    {
        Auth::logout();
        return redirect()->route('landing');
    }
}