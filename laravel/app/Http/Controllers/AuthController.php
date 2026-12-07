<?php
namespace App\Http\Controllers;
use App\Models\LogAudit;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
class AuthController extends Controller
{
    public function loginForm() { return view('auth.login'); }
    public function login(Request $request)
    {
        $credentials=$request->validate(['username'=>'required','password'=>'required']);
        if (!Auth::attempt($credentials, $request->boolean('remember'))) return back()->withErrors(['username'=>'Username atau password salah'])->onlyInput('username');
        $request->session()->regenerate();
        LogAudit::create(['id_user'=>auth()->id(),'aksi'=>'Login ke sistem','waktu'=>now()]);
        return auth()->user()->isGuruPiket() ? redirect()->route('guru-piket.dashboard') : redirect()->route('satpam.dashboard');
    }
    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('login');
    }
}
