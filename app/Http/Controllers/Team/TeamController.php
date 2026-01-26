<?php

namespace App\Http\Controllers\Team;

use Illuminate\Routing\Controller;
use App\UseCases\Auth\RegisterUser\DTOs\RegisterUserInputDTO;
use App\Http\Requests\Teams\AddTeamRequest;

class TeamController extends Controller
{
    public function addTeammates(AddTeamRequest $request)
    {
        $data = $request->validated();
        $registerUserDTOs = collect();
        foreach($data['users'] as $userData) {
            $registerUserDTOs->push(new RegisterUserInputDTO(
                $userData['first_name'],
                $userData['last_name'],
                $userData['email'],
                $userData['team_name'],//я нихуя не понял что с password тут делать:)
                $userData['role']
            ));
        }
    }
}
