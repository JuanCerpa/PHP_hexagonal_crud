<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Services;

use JuanCerpa\UseCases\Ports\In\GetAllUsersUseCase;
use JuanCerpa\UseCases\Ports\Out\GetAllUsersPort;
use JuanCerpa\UseCases\Services\Dto\Queries\GetAllUsersQuery;
use JuanCerpa\Core\Models\UserModel;

final class GetAllUsersService implements GetAllUsersUseCase
{
    public function __construct(
        private GetAllUsersPort $getAllUsersPort,
    ) {
    }

    /**
     * @return list<UserModel>
     */
    public function execute(GetAllUsersQuery $query): array
    {
        return $this->getAllUsersPort->getAll();
    }
}
