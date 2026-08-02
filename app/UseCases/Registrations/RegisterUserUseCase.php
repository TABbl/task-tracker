<?php

namespace App\UseCases\Registrations;

use App\Models\User;
use App\Services\AuthTokenService;
use App\UseCases\Registrations\DTOs\RegisterUserInputDTO;
use App\UseCases\Registrations\DTOs\RegisterUserDTO;

class RegisterUserUseCase
{
    public function __construct(protected AuthTokenService $authTokenService) {}

    public function execute(RegisterUserInputDTO $dto): RegisterUserDTO
    {
        $user = User::create([
            'first_name' => $dto->getFirstName(),
            'last_name' => $dto->getLastName(),
            'email' => $dto->getEmail(),
        ]);
        $token = $this->authTokenService->createToken($user);
        return new RegisterUserDTO($user, $token);
    }
}
