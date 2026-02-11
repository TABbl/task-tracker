<?php

namespace App\UseCases\Auth;

use App\Jobs\SendAuthCodeToEmailJob;
use App\UseCases\Auth\DTOs\SendAuthCodeToEmailInputDTO;

class SendAuthCodeToEmailUseCase
{
    public function execute(SendAuthCodeToEmailInputDTO $dto): void
    {
        SendAuthCodeToEmailJob::dispatch($dto->getEmail());
    }
}
