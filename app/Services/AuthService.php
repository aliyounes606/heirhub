<?php

namespace App\Services;

use App\Contracts\AuthServiceInterface;
use App\Enums\UserRole;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthService implements AuthServiceInterface
{
    public function register(array $data): array
    {
        return DB::transaction(function () use ($data) {



            $user = User::create([
                'first_name' => $data['first_name'],
                'last_name' => $data['last_name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => $data['role'],
                'city_id' => $data['city_id'],

            ]);

            if ($user->role === UserRole::Freelancer) {
                $user->profile()->create([
                    'bio' => null,
                    'hourly_rate' => null,
                    'avatar_url' => null,
                    'phone' => null,
                    'availability' => \App\Enums\Availability::Available->value,
                    'portfolio_links' => [],
                    'skills_summary' => [],
                ]);
            }

            $token = $user->createToken('auth_token')->plainTextToken;

            return [
                'user' => $user,
                'token' => $token,
            ];
        });
    }

    public function login(array $credentials): array
    {
        $user = User::where('email', $credentials['email'])->first();

        if (!$user || !Hash::check($credentials['password'], $user->password)) {
            throw ValidationException::withMessages([
                'email' => ['البيانات المدخلة غير صحيحة.'],
            ]);
        }

        $token = $user->createToken('auth_token')->plainTextToken;

        return [
            'user' => $user,
            'token' => $token,
        ];
    }

    public function logout(User $user): void
    {
        $user->currentAccessToken()->delete();
    }
}
