<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\In;

use JuanCerpa\UseCases\Services\Dto\Queries\GetAllUsersQuery;
use JuanCerpa\Core\Models\UserModel;

interface GetAllUsersUseCase
{
    /**
     * @return list<UserModel>
     */
    public function execute(GetAllUsersQuery $query): array;
}
