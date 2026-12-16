<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Concerns\ApiResponse;
use App\Http\Controllers\Controller;
use App\Http\Resources\UserResource;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rules\Password;
use Illuminate\Validation\ValidationException;

/**
 * Autentikasi API memakai token Laravel Sanctum.
 * Token dikirim di header:  Authorization: Bearer <token>
 */
class AuthController extends Controller
{
    use ApiResponse;

    /** POST /api/register — daftar akun pemain (bukan admin) */
    public function register(Request $request)
    {
        $data = $request->validate([
            'name'        => ['required', 'string', 'max:100'],
            'email'       => ['required', 'email', 'max:150', 'unique:users,email'],
            'password'    => ['required', 'confirmed', Password::min(8)],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::create([
            'name'     => $data['name'],
            'email'    => $data['email'],
            'password' => Hash::make($data['password']),
        ]);

        return $this->created($this->tokenPayload($user, $data['device_name'] ?? 'mobile'), 'Akun berhasil dibuat.');
    }

    /** POST /api/login */
    public function login(Request $request)
    {
        $data = $request->validate([
            'email'       => ['required', 'email'],
            'password'    => ['required'],
            'device_name' => ['nullable', 'string', 'max:100'],
        ]);

        $user = User::where('email', $data['email'])->first();

        if (! $user || ! Hash::check($data['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['Email atau password salah.'],
            ]);
        }

        \App\Models\ActivityLog::record('login', null, ['via' => ['old' => null, 'new' => 'api · ' . ($data['device_name'] ?? 'mobile')]], $user);

        return $this->ok($this->tokenPayload($user, $data['device_name'] ?? 'mobile'), 'Login berhasil.');
    }

    /** GET /api/me */
    public function me(Request $request)
    {
        return $this->ok($this->item(new UserResource($request->user())), 'Data akun.');
    }

    /** POST /api/logout — hapus token yang sedang dipakai */
    public function logout(Request $request)
    {
        $request->user()->currentAccessToken()?->delete();

        return $this->ok(null, 'Logout berhasil.');
    }

    private function tokenPayload(User $user, string $device): array
    {
        return [
            'user'       => $this->item(new UserResource($user)),
            'token'      => $user->createToken($device)->plainTextToken,
            'token_type' => 'Bearer',
        ];
    }
}
