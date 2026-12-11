<?php
namespace App\Http\Controllers\Auth;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
class SessionController extends Controller {
    public function create() { return view('auth.login'); }
    public function store(Request $request) {
        if (is_string($request->input('email'))) $request->merge(['email'=>Str::lower(trim($request->input('email')))]);
        $data = $request->validate(['email'=>['required','string','email','max:255'], 'password'=>['required','string','max:255']]);
        $key = 'login:'.hash('sha256', $data['email'].'|'.$request->ip());
        if (RateLimiter::tooManyAttempts($key, 5)) {
            throw ValidationException::withMessages(['email'=>'Terlalu banyak percobaan. Coba lagi dalam '.RateLimiter::availableIn($key).' detik.']);
        }
        if (!Auth::attempt([...$data, 'is_active'=>true])) {
            RateLimiter::hit($key, 60);
            throw ValidationException::withMessages(['email'=>'Email atau password salah, atau akun tidak aktif.']);
        }
        RateLimiter::clear($key);
        $request->session()->regenerate();
        return redirect()->intended(route('admin.dashboard'));
    }
    public function destroy(Request $request) {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login')->with('success','Anda telah keluar.');
    }
}
