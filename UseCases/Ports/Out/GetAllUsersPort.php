<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\Out;

use JuanCerpa\Core\Models\UserModel;

interface GetAllUsersPort
{
    /**
     * @return list<UserModel>
     */
    public function getAll(): array;
}
