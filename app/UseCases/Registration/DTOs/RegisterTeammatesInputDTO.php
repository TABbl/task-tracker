<?php

namespace App\UseCases\Registration\DTOs;

use Illuminate\Support\Collection;
use Illuminate\Http\Request;
use App\UseCases\Auth\RegisterUser\DTOs\RegisterUserInputDTO;
class RegisterTeammatesInputDTO
{
    public function __construct(
        protected readonly Collection $users,

    ) {}
    public function getUsers(): Collection
    {
        return $this->users;
    }
    public static function fromRequest(Request $request): RegisterTeammatesInputDTO
    {
        $data = $request->validated();
        $registerUsersDTOs = collect();
        foreach ($data['users'] as $userData) {
            $password = random_int(10000, 99999);
            $registerUsersDTOs->push(new RegisterUserInputDTO(
                $userData['first_name'],
                $userData['last_name'],
                $userData['email'],
                $password,
                $userData['role']
            ));
        }
        return new RegisterTeammatesInputDTO($registerUsersDTOs);
    }
}
