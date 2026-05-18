<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Services;

use JuanCerpa\UseCases\Ports\In\GetUserByIdUseCase;
use JuanCerpa\UseCases\Ports\Out\GetUserByIdPort;
use JuanCerpa\UseCases\Services\Dto\Queries\GetUserByIdQuery;
use JuanCerpa\UseCases\Services\Mappers\UserApplicationMapper;
use JuanCerpa\Core\Exceptions\UserNotFoundException;
use JuanCerpa\Core\Models\UserModel;

final class GetUserByIdService implements GetUserByIdUseCase
{
    public function __construct(
        private GetUserByIdPort $getUserByIdPort,
    ) {
    }

    public function execute(GetUserByIdQuery $query): UserModel
    {
        $userId = UserApplicationMapper::fromGetUserByIdQueryToUserId($query);
        $user = $this->getUserByIdPort->getById($userId);
        if ($user === null) {
            throw UserNotFoundException::becauseIdWasNotFound($userId->value());
        }

        return $user;
    }
}
