<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    // tampilkan halaman login/register, tab awal tergantung url-nya
    public function form(Request $request)
    {
        if ($request->session()->has('id_admin')) {
            return redirect('/admin');
        }
        if ($request->session()->has('id_pengguna')) {
            return redirect('/profile');
        }

        // kalau datang dari popup (misal dari activities), habis login balik ke halaman itu
        $boleh = ['activities' => '/activities', 'about' => '/about', 'home' => '/'];
        $next = $request->query('next');
        if ($next && isset($boleh[$next])) {
            $request->session()->put('url.intended', url($boleh[$next]));
        }

        $mode = $request->is('register') ? 'register' : 'login';
        return view('auth', compact('mode'));
    }

    // proses login, bisa sebagai pengguna (pakai email) atau admin (pakai username)
    public function login(Request $request)
    {
        $data = $request->validateWithBag('login', [
            'peran'     => ['required', 'in:pengguna,admin'],
            'identitas' => ['required'],
            'password'  => ['required'],
        ], [
            'peran.required'     => 'Pilih masuk sebagai pengguna atau admin.',
            'peran.in'           => 'Pilihan peran tidak dikenal.',
            'identitas.required' => 'Email atau username wajib diisi.',
            'password.required'  => 'Password wajib diisi.',
        ]);

        $admin   = $data['peran'] === 'admin';
        $tabel   = $admin ? 'admin' : 'pengguna';
        $kolomId = $admin ? 'id_admin' : 'id_pengguna';

        if (!$admin && !filter_var($data['identitas'], FILTER_VALIDATE_EMAIL)) {
            return back()
                ->withErrors(['identitas' => 'Format email belum benar.'], 'login')
                ->withInput($request->only('identitas', 'peran'));
        }

        $baris = $admin
            ? DB::table('admin')->where('username', $data['identitas'])->first()
            : DB::table('pengguna')->where('email', $data['identitas'])->first();
        $cocok = false;

        if ($baris) {
            if (str_starts_with($baris->password, '$2y$')) {
                // password bcrypt (admin, dan pengguna yang daftar lewat halaman register)
                $cocok = Hash::check($data['password'], $baris->password);
            } elseif (!$admin && hash_equals($baris->password, hash('sha256', $data['password']))) {
                // password bawaan dari greenstep_db.sql (SHA2-256), langsung dinaikkan ke bcrypt
                $cocok = true;
                DB::table('pengguna')
                    ->where('id_pengguna', $baris->id_pengguna)
                    ->update(['password' => Hash::make($data['password'])]);
            }
        }

        if (!$cocok) {
            return back()
                ->withErrors(['identitas' => ($admin ? 'Username' : 'Email') . ' atau password salah.'], 'login')
                ->withInput($request->only('identitas', 'peran'));
        }

        // satu browser cuma boleh login sebagai satu peran
        $request->session()->regenerate();
        $request->session()->forget(['id_admin', 'id_pengguna']);
        $request->session()->put($kolomId, $baris->$kolomId);

        if ($admin) {
            $request->session()->forget('url.intended');
            $respon = redirect('/admin');
        } else {
            $respon = redirect()->intended('/profile');
        }

        // "ingat saya": simpan token acak di cookie (30 hari), di database cuma hash-nya
        if ($request->boolean('ingat')) {
            $token = Str::random(64);
            DB::table($tabel)->where($kolomId, $baris->$kolomId)->update(['remember_token' => hash('sha256', $token)]);

            $isi = $data['peran'] . '|' . $baris->$kolomId . '|' . $token;
            $respon->withCookie(cookie('gs_ingat', $isi, 60 * 24 * 30, '/', null, $request->isSecure(), true, false, 'lax'));
        } else {
            $respon->withCookie(Cookie::forget('gs_ingat'));
        }

        return $respon;
    }

    // proses register, habis itu langsung login
    public function register(Request $request)
    {
        $data = $request->validateWithBag('register', [
            'nama'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'email', 'max:100', 'unique:pengguna,email'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ], [
            'nama.required'      => 'Nama wajib diisi.',
            'nama.max'           => 'Nama maksimal 100 karakter.',
            'email.required'     => 'Email wajib diisi.',
            'email.email'        => 'Format email belum benar.',
            'email.max'          => 'Email maksimal 100 karakter.',
            'email.unique'       => 'Email ini sudah terdaftar.',
            'password.required'  => 'Password wajib diisi.',
            'password.min'       => 'Password minimal 6 karakter.',
            'password.confirmed' => 'Konfirmasi password tidak sama.',
        ]);

        $id = DB::table('pengguna')->insertGetId([
            'nama'     => $data['nama'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        $request->session()->regenerate();
        $request->session()->put('id_pengguna', $id);

        return redirect()->intended('/profile')->with('status', 'Akun berhasil dibuat. Selamat datang!');
    }

    // logout: sesi dihapus, token "ingat saya" di database dan cookie-nya juga dibuang
    public function logout(Request $request)
    {
        if ($id = $request->session()->get('id_admin')) {
            DB::table('admin')->where('id_admin', $id)->update(['remember_token' => null]);
        }
        if ($id = $request->session()->get('id_pengguna')) {
            DB::table('pengguna')->where('id_pengguna', $id)->update(['remember_token' => null]);
        }

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/')->withCookie(Cookie::forget('gs_ingat'));
    }
}