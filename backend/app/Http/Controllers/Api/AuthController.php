<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Patient;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;

class AuthController extends Controller
{
    public function register(Request $request)
    {
        $name = $request->input('namaLengkap', $request->input('name'));

        $validator = Validator::make([
            'name' => $name,
            'nik' => $request->input('nik'),
            'email' => $request->input('email'),
            'phone' => $request->input('phone'),
            'password' => $request->input('password'),
            'password_confirmation' => $request->input('confirmPassword', $request->input('password_confirmation')),
        ], [
            'name' => ['required', 'string', 'max:255'],
            'nik' => ['required', 'digits:16', 'unique:patients,nik'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['nullable', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], [
            'nik.digits' => 'NIK harus 16 digit.',
            'password.confirmed' => 'Konfirmasi password tidak cocok.',
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $created = DB::transaction(function () use ($validator) {
            $data = $validator->validated();

            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'pasien',
                'is_active' => true,
            ]);

            $patient = Patient::create([
                'user_id' => $user->id,
                'nik' => $data['nik'],
                'name' => $data['name'],
                'phone' => $data['phone'] ?? null,
            ]);

            return [$user, $patient];
        });

        [$user, $patient] = $created;

        return response()->json([
            'message' => 'Registrasi pasien berhasil.',
            'data' => [
                'user' => $user,
                'patient' => $patient,
            ],
        ], 201);
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'emailOrNik' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if ($validator->fails()) {
            return response()->json([
                'message' => 'Validasi gagal.',
                'errors' => $validator->errors(),
            ], 422);
        }

        $credential = $request->string('emailOrNik')->trim()->value();

        $user = User::query()
            ->where('email', $credential)
            ->orWhereHas('patient', function ($query) use ($credential) {
                $query->where('nik', $credential);
            })
            ->with('patient')
            ->first();

        if (! $user || ! Hash::check($request->input('password'), $user->password)) {
            return response()->json([
                'message' => 'Email/NIK atau password salah.',
            ], 401);
        }

        if (! $user->is_active) {
            return response()->json([
                'message' => 'Akun tidak aktif. Silakan hubungi admin.',
            ], 403);
        }

        return response()->json([
            'message' => 'Login berhasil.',
            'data' => [
                'user' => $user,
                'patient' => $user->patient,
            ],
        ]);
    }

    public function logout(Request $request)
    {
        if (auth()->check()) {
            auth()->logout();
        }

        if ($request->hasSession()) {
            $request->session()->invalidate();
            $request->session()->regenerateToken();
        }

        return response()->json([
            'message' => 'Logout berhasil.',
        ]);
    }
}
