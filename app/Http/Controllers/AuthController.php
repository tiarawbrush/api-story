<?php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Http;

class AuthController extends Controller
{
    public function showLogin() {
        return view('auth.login');
    }

    public function login(Request $request) {
        $response = Http::asJson()->withHeaders([
            'Accept' => 'application/json',
            'User-Agent' => 'PostmanRuntime/7.32.0',
        ])->post('https://story-api.dicoding.dev/v1/login', [
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->status() === 200) {
            session(['token' => $response['loginResult']['token']]);
            return redirect('/stories');
        }
        return back()->with('error', 'Login gagal, periksa kembali');
    }

    public function showRegister() {
        return view('auth.register');
    }

    public function register(Request $request) {
        $response = Http::post('https://story-api.dicoding.dev/v1/register', [
            'name' => $request->name,
            'email' => $request->email,
            'password' => $request->password,
        ]);

        if ($response->successful()) {
            return redirect()->route('login')->with('success', 'Registrasi berhasil, silakan login.');
        }
        return back()->with('error', 'Registrasi gagal');
    }
}
