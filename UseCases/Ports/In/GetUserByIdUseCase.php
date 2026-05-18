<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\In;

use JuanCerpa\UseCases\Services\Dto\Queries\GetUserByIdQuery;
use JuanCerpa\Core\Models\UserModel;

interface GetUserByIdUseCase
{
    public function execute(GetUserByIdQuery $query): UserModel;
}
