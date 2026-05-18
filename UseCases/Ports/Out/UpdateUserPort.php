<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\Out;

use JuanCerpa\Core\Models\UserModel;

interface UpdateUserPort
{
    public function update(UserModel $user): UserModel;
}
