<?php

namespace App\Enums\Users;

enum UserRoleEnum: int
{
    case ADMIN = 1;
    case MANAGER = 2;
    case MEMBER = 3;
    public static function getIntValues(): array
    {
        return [self::ADMIN->value, self::MANAGER->value, self::MEMBER->value];
    }
}
