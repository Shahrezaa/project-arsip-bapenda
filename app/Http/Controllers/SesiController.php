<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User; // Pastikan model User diimpor

class SesiController extends Controller
{
    function index(){
        return view('login');
    }

function login(Request $request)
{
    $request->validate([
        'name' => 'required|string|max:18',
        'password' => 'required|string|max:18'
    ], [
        'name.required' => 'Username/NIP Wajib Diisi',
        'password.required' => 'Password Wajib Diisi',
    ]);

    $input = $request->name;
    $password = $request->password;

    // Cari user dengan name atau nip
    $user = User::where('name', $input)
                ->orWhere('nip', $input)
                ->first();

    if (!$user) {
        return back()->withErrors('Username/NIP tidak ditemukan!')->withInput();
    }

    // Pastikan password cocok
    if (!Hash::check($password, $user->password)) {
        return back()->withErrors('Password salah!')->withInput();
    }

    // Login user
    Auth::login($user);
    $request->session()->regenerate();

    return redirect()->route('dashboard.beranda');
}


    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}