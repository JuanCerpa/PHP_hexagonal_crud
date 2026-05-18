<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Services;

use JuanCerpa\UseCases\Ports\In\DeleteUserUseCase;
use JuanCerpa\UseCases\Ports\Out\DeleteUserPort;
use JuanCerpa\UseCases\Ports\Out\GetUserByIdPort;
use JuanCerpa\UseCases\Services\Dto\Commands\DeleteUserCommand;
use JuanCerpa\UseCases\Services\Mappers\UserApplicationMapper;
use JuanCerpa\Core\Exceptions\UserNotFoundException;

final class DeleteUserService implements DeleteUserUseCase
{
    public function __construct(
        private DeleteUserPort $deleteUserPort,
        private GetUserByIdPort $getUserByIdPort,
    ) {
    }

    public function execute(DeleteUserCommand $command): void
    {
        $userId = UserApplicationMapper::fromDeleteCommandToUserId($command);
        $existingUser = $this->getUserByIdPort->getById($userId);
        if ($existingUser === null) {
            throw UserNotFoundException::becauseIdWasNotFound($userId->value());
        }

        $this->deleteUserPort->delete($userId);
    }
}
