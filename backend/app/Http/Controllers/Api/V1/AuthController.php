<?php

namespace App\Http\Controllers\Api\V1;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;

class AuthController extends Controller
{
    public function register(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:120'],
            'email' => ['required', 'email', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:25'],
            'password' => ['required', 'string', 'min:6'],
        ]);

        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'phone' => $validated['phone'],
            'password' => Hash::make($validated['password']),
            'role' => 'passenger',
        ]);

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ], 201);
    }

    public function login(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $user = User::where('email', $validated['email'])->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Email atau password salah.'], 401);
        }

        $token = $user->createToken('mobile')->plainTextToken;

        return response()->json([
            'user' => $user,
            'token' => $token,
        ]);
    }

    public function logout(Request $request): JsonResponse
    {
        $request->user()->currentAccessToken()?->delete();

        return response()->json(['message' => 'Berhasil logout.']);
    }

    public function sendOtp(Request $request): JsonResponse
    {
        $validated = $request->validate(['contact' => ['required', 'string', 'max:120']]);

        if (User::where('email', $validated['contact'])->exists()) {
            return response()->json(['message' => 'Email sudah terdaftar. Silakan masuk.'], 422);
        }

        $otp = '123456'; // Demo OTP
        Cache::put('otp:' . $validated['contact'], $otp, now()->addMinutes(5));

        return response()->json([
            'message' => 'Kode OTP berhasil dikirim (Simulasi).',
            'demo_otp' => $otp,
        ]);
    }

    public function verifyOtp(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'contact' => ['required', 'string', 'max:120'],
            'otp' => ['required', 'string', 'size:6'],
        ]);

        $cached = Cache::get('otp:' . $validated['contact']);
        if ($validated['otp'] !== '123456' && $cached !== $validated['otp']) {
            return response()->json(['message' => 'Kode OTP tidak valid atau kedaluwarsa.'], 422);
        }

        Cache::forget('otp:' . $validated['contact']);

        return response()->json(['message' => 'OTP terverifikasi.']);
    }

    public function updatePassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if (Hash::check($validated['password'], $request->user()->password)) {
            return response()->json(['message' => 'Password baru tidak boleh sama dengan password lama.'], 422);
        }

        $request->user()->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json(['message' => 'Password berhasil diperbarui.']);
    }

    public function resetPassword(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
            'otp' => ['required', 'string', 'size:6'],
            'password' => ['required', 'string', 'min:6', 'confirmed'],
        ]);

        if ($validated['otp'] !== '123456') {
            return response()->json(['message' => 'Kode OTP tidak valid.'], 422);
        }

        $user = User::where('email', $validated['email'])->firstOrFail();
        if (Hash::check($validated['password'], $user->password)) {
            return response()->json(['message' => 'Password baru tidak boleh sama dengan password lama.'], 422);
        }

        $user->update([
            'password' => Hash::make($validated['password']),
        ]);

        return response()->json(['message' => 'Password berhasil direset. Silakan login dengan password baru.']);
    }

    public function checkEmail(Request $request): JsonResponse
    {
        $request->validate([
            'email' => ['required', 'email', 'exists:users,email'],
        ], [
            'email.exists' => 'Email tidak terdaftar di sistem.',
        ]);

        return response()->json(['message' => 'Email terdaftar.']);
    }
}
