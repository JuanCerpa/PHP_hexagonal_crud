<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\Out;

use JuanCerpa\Core\Models\UserModel;

interface SaveUserPort
{
    public function save(UserModel $user): UserModel;
}
