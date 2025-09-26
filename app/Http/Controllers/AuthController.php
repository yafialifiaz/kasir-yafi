<?php
// app/Http/Controllers/AuthController.php
// app/Http/Controllers/AuthController.php
namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\User;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function index()
{
    $users = User::all(); // ambil semua user
    return view('auth.index', compact('users'));
}

    // Menampilkan form register
    public function create()
    {
        return view('auth.register');
    }

    // Menangani proses registrasi
   // app/Http/Controllers/AuthController.php
public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'name' => 'required|string|max:255',
        'email' => 'required|email|unique:users,email',
        'password' => 'required|min:6|confirmed',
        'role' => 'required|in:admin,kasir',
    ]);
    
    $user = new User();
    $user->name = $request->name;
    $user->email = $request->email;
    $user->password = Hash::make($request->password);
    $user->role = $request->role; // ini penting
    $user->save();
    

    // Redirect ke halaman login setelah registrasi
    return redirect()->route('register.index')->with('success', 'Akun berhasil dibuat.');
}


    // Menampilkan form login
    public function showLoginForm()
    {

        return view('auth.login');
    }

    // Menangani proses login
    public function login(Request $request)
    {
        // Validasi input login
        $request->validate([
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        // Autentikasi menggunakan email dan password
        if (Auth::attempt(['email' => $request->email, 'password' => $request->password])) {
            // Login sukses, arahkan ke halaman dashboard atau halaman lain
            return view ('layout'); // Sesuaikan dengan rute yang ada
            
        } else {
            // Jika login gagal
            return back()->withErrors(['email' => 'Email atau password salah']);
        }
    }

    public function logout(Request $request)
    {
        Auth::logout();
    
        $request->session()->invalidate();
        $request->session()->regenerateToken();
    
        return redirect()->route('login');
    }
    public function destroy($id)
{
    $user = User::findOrFail($id);
    $user->delete();

    return redirect()->route('register.index')->with('success', 'User berhasil dihapus.');
}

}