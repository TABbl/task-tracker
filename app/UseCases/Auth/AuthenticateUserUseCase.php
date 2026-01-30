<?php

namespace App\UseCases\Auth;

use App\Models\User;
use App\UseCases\Auth\DTOs\AuthenticateUserInputDTO;
use Exception;
use Illuminate\Support\Facades\DB;

class AuthenticateUserUseCase
{
    public function execute(AuthenticateUserInputDTO $dto): string
    {
        // TODO remove query out of here and add attempt limit or expiration date for code
        $isCodeExists = DB::table('auth_codes')->where('email', $dto->getEmail())
            ->where('code', $dto->getAuthCode())->exists();
        if ($isCodeExists) {
            $user = User::where('email', $dto->getEmail())->first();
            return $user->createToken('auth')->plainTextToken;
        }
        throw new Exception('invalid email or code');
    }
}
