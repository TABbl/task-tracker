<?php

namespace App\Http\Controllers\Users;

use App\UseCases\Auth\RegisterUser\DTOs\RegisterUserInputDTO;
use Illuminate\Routing\Controller;
use App\Http\Requests\Users\RegisterUserRequest;
use App\UseCases\Auth\RegisterUser\RegisterUserUseCase;

class UserController extends Controller
{
    /* public function registerUser(RegisterUserRequest $request, RegisterUserUseCase $registerUserUseCase): void
    {
        $data = $request->validated();
        $dto = new RegisterUserInputDTO($data['first_name'], $data['last_name'], $data['email'], $data['password'], $data['team_name']);
        $user = $registerUserUseCase->execute($dto);
    } */
}
