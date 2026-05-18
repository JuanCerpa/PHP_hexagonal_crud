<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\Out;

use JuanCerpa\Core\Models\UserModel;
use JuanCerpa\Core\ValueObjects\UserId;

interface GetUserByIdPort
{
    public function getById(UserId $userId): ?UserModel;
}
