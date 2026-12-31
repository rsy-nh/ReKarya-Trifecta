<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth', ['mode' => 'login']);
    }
    public function showRegister()
    {
        return view('auth', ['mode' => 'register']);
    }

    public function login(Request $request)
    {
        $cred = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], ['login.required' => 'Username atau email wajib diisi.', 'password.required' => 'Kata sandi wajib diisi.']);

        $field = filter_var($cred['login'], FILTER_VALIDATE_EMAIL) ? 'email' : 'username';

        if (Auth::attempt([$field => $cred['login'], 'password' => $cred['password']], $request->boolean('remember'))) {
            $request->session()->regenerate();
            session(['locale' => Auth::user()->language]);
            return redirect()->intended(route('home'))->with('success', 'Selamat datang, ' . Auth::user()->display_name . '!');
        }
        return back()->withErrors(['login' => 'Username/email atau kata sandi salah.'])->onlyInput('login');
    }

    public function register(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash:ascii', 'unique:users,username'],
            'email' => ['required', 'string', 'email', 'max:100', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'terms' => ['accepted'],
        ], [
            'username.alpha_dash' => 'Username hanya boleh huruf, angka, (-), atau (_).',
            'email.max' => 'Email maksimal 100 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'terms.accepted' => 'Kamu wajib menyetujui Syarat & Ketentuan.',
        ]);

        User::create([
            'name' => $data['name'],
            'username' => $data['username'],
            'email' => $data['email'],
            'password' => Hash::make($data['password']),
            'role' => 'user',
            'language' => session('locale', 'id'),
        ]);
        return redirect()->route('login')->with('status', 'Akun berhasil dibuat! Silakan login.');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();
        return redirect()->route('home');
    }

    public function account(string $tab = 'profil')
    {
        $user = Auth::user();
        $notifications = DB::table('notifications')->where('user_id', $user->id)->orderByDesc('created_at')->limit(30)->get();
        return view('account', compact('user', 'tab', 'notifications'));
    }

    public function updateProfile(Request $request)
    {
        /** @var User $user */
        $user = Auth::user();
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash:ascii', Rule::unique('users')->ignore($user->id)],
            'email' => ['required', 'email', 'max:100', Rule::unique('users')->ignore($user->id)],
            'profile_picture' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ]);

        if ($request->hasFile('profile_picture')) {
            $dir = public_path('uploads/profiles');
            File::ensureDirectoryExists($dir);
            if ($user->profile_picture && File::exists(public_path($user->profile_picture))) File::delete(public_path($user->profile_picture));
            $file = $request->file('profile_picture');
            $filename = 'user_' . $user->id . '_' . time() . '_' . Str::random(6) . '.' . $file->extension();
            $file->move($dir, $filename);
            $data['profile_picture'] = 'uploads/profiles/' . $filename;
        } else {
            unset($data['profile_picture']);
        }

        $user->update($data);
        return back()->with('success', 'Profil berhasil diperbarui.');
    }

    public function deletePicture()
    {
        /** @var User $user */
        $user = Auth::user();
        if ($user->profile_picture && File::exists(public_path($user->profile_picture))) File::delete(public_path($user->profile_picture));
        $user->update(['profile_picture' => null]);
        return back()->with('success', 'Foto profil berhasil dihapus.');
    }

    public function updatePassword(Request $request)
    {
        $request->validate(['current_password' => ['required'], 'password' => ['required', 'string', 'min:8', 'confirmed']]);
        /** @var User $user */
        $user = Auth::user();
        if (!Hash::check($request->current_password, $user->password)) {
            return back()->withErrors(['current_password' => 'Password saat ini tidak sesuai.']);
        }
        $user->update(['password' => Hash::make($request->password)]);
        $request->session()->regenerate();
        return back()->with('success', 'Password berhasil diubah.');
    }

    public function updateSettings(Request $request)
    {
        $data = $request->validate([
            'zona_waktu' => ['required', 'in:Asia/Jakarta,Asia/Makassar,Asia/Jayapura'],
            'mata_uang' => ['required', 'in:IDR,USD'],
            'opsi_kemasan' => ['required', 'in:wadah_sendiri,kardus_daur_ulang'],
        ]);

        Auth::user()->update(['settings' => [
            'zona_waktu' => $data['zona_waktu'],
            'mata_uang' => $data['mata_uang'],
            'opsi_kemasan' => $data['opsi_kemasan'],
            'notif_status_pesanan' => $request->boolean('notif_status_pesanan'),
            'notif_promo_eco' => $request->boolean('notif_promo_eco'),
            'notif_pesan' => $request->boolean('notif_pesan'),
            'notif_newsletter' => $request->boolean('notif_newsletter'),
            'tampilkan_toko' => $request->boolean('tampilkan_toko'),
            'two_factor_enabled' => $request->boolean('two_factor_enabled'),
        ]]);
        return back()->with('success', 'Pengaturan akun berhasil disimpan.');
    }

    public function updateLanguage(Request $request)
    {
        $data = $request->validate(['locale' => ['required', 'in:id,en']]);
        Auth::user()->update(['language' => $data['locale']]);
        session(['locale' => $data['locale']]);
        return back()->with('success', $data['locale'] === 'en' ? 'Language switched to English.' : 'Bahasa diubah ke Bahasa Indonesia.');
    }

    public function markNotificationsRead()
    {
        DB::table('notifications')->where('user_id', Auth::id())->where('is_read', false)->update(['is_read' => true, 'updated_at' => now()]);
        return back()->with('success', 'Semua notifikasi ditandai sudah dibaca.');
    }
}
