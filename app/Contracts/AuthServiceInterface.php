<?php

namespace App\Contracts;

use App\Models\User;

interface AuthServiceInterface
{
    /**
     * Register a new user and generate an auth token.
     *
     * @param array $data Validated user registration data
     * @return array Contains 'user' (User instance) and 'token' (string)
     */
    public function register(array $data): array;

    /**
     * Authenticate a user by credentials and generate a token.
     *
     * @param array $credentials Contains 'email' and 'password'
     * @return array Contains 'user' and 'token'
     * @throws \Illuminate\Validation\ValidationException
     */
    public function login(array $credentials): array;

    /**
     * Revoke the current access token for the given user.
     *
     * @param User $user Authenticated user
     * @return void
     */
    public function logout(User $user): void;
}
