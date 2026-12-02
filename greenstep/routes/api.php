<?php

use App\Http\Controllers\AdminController;
use App\Http\Controllers\MisiController;
use App\Models\Admin;
use App\Models\Pengguna;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MisiApiController;
use App\Http\Controllers\Api\ArtikelApiController;
use App\Http\Controllers\Api\ProfilApiController;

Route::post('/login', function (Request $request) {
    $data = $request->validate([
        'peran'     => ['required', 'in:pengguna,admin'],
        'identitas' => ['required'],
        'password'  => ['required'],
    ]);

        $user = $data['peran'] === 'admin'
            ? Admin::where('username', $data['identitas'])->first()
            : Pengguna::where('email', $data['identitas'])->first();

        $cocok = false;
        if ($user) {
            if (str_starts_with($user->password, '$2y$')) {
                $cocok = Hash::check($data['password'], $user->password);
            } elseif ($data['peran'] === 'pengguna' && hash_equals($user->password, hash('sha256', $data['password']))) {
                // password bawaan SQL (SHA-256): cocok, dinaikkan ke bcrypt seperti login web
                $cocok = true;
                $user->password = Hash::make($data['password']);
                $user->save();
            }
        }

        if (!$cocok) {
            return response()->json(['status' => 'error', 'message' => 'Identitas atau password salah.', 'data' => null], 401);
        }

        $token = $user->createToken('postman', [$data['peran']])->plainTextToken;
        return response()->json(['status' => 'success', 'message' => 'Login berhasil.', 'data' => ['token' => $token, 'peran' => $data['peran']]], 200);
});

Route::apiResource('misi', MisiApiController::class)->only(['index', 'show']);
Route::apiResource('artikel', ArtikelApiController::class)->only(['index', 'show']);
Route::middleware('auth:sanctum')->group(function () {
    Route::post('/logout', function (Request $request) {
        $request->user()->currentAccessToken()->delete();
        return response()->json(['status' => 'success', 'message' => 'Logout berhasil.', 'data' => null]);
    });

    Route::middleware('ability:pengguna')->group(function () {
        Route::post('/misi/reset', [MisiController::class, 'reset']);
        Route::post('/misi/{id}/selesai', [MisiController::class, 'selesai'])->whereNumber('id');
        Route::delete('/profile/foto', [ProfilApiController::class, 'hapusFoto']);
    });

    Route::middleware('ability:admin')->prefix('admin')->group(function () {
        Route::get('/pengguna', [AdminController::class, 'pengguna']);
    });

    Route::middleware('ability:admin')->group(function () {
        Route::apiResource('misi', MisiApiController::class)->only(['store', 'update', 'destroy']);
        Route::apiResource('artikel', ArtikelApiController::class)->only(['store', 'update', 'destroy']);
    });
});