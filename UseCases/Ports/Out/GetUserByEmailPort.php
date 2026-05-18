<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\Out;

use JuanCerpa\Core\Models\UserModel;
use JuanCerpa\Core\ValueObjects\UserEmail;

interface GetUserByEmailPort
{
    public function getByEmail(UserEmail $email): ?UserModel;
}
