<?php

namespace App\Services;

use App\Models\User;

class AuthTokenService
{
    public function createToken(User $user): string
    {
        return $user->createToken('auth')->plainTextToken;
    }
}
