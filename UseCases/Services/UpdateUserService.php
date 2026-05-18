<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Services;

use JuanCerpa\UseCases\Ports\In\UpdateUserUseCase;
use JuanCerpa\UseCases\Ports\Out\GetUserByEmailPort;
use JuanCerpa\UseCases\Ports\Out\GetUserByIdPort;
use JuanCerpa\UseCases\Ports\Out\UpdateUserPort;
use JuanCerpa\UseCases\Services\Dto\Commands\UpdateUserCommand;
use JuanCerpa\Core\Exceptions\UserAlreadyExistsException;
use JuanCerpa\Core\Exceptions\UserNotFoundException;
use JuanCerpa\Core\Models\UserModel;
use JuanCerpa\Core\ValueObjects\UserEmail;
use JuanCerpa\Core\ValueObjects\UserId;
use JuanCerpa\Core\ValueObjects\UserName;
use JuanCerpa\Core\ValueObjects\UserPassword;

final class UpdateUserService implements UpdateUserUseCase
{
    public function __construct(
        private UpdateUserPort $updateUserPort,
        private GetUserByIdPort $getUserByIdPort,
        private GetUserByEmailPort $getUserByEmailPort,
    ) {
    }

    public function execute(UpdateUserCommand $command): UserModel
    {
        $userId = new UserId($command->getId());
        $currentUser = $this->getUserByIdPort->getById($userId);
        if ($currentUser === null) {
            throw UserNotFoundException::becauseIdWasNotFound($userId->value());
        }

        $newEmail = new UserEmail($command->getEmail());
        $userWithSameEmail = $this->getUserByEmailPort->getByEmail($newEmail);
        if ($userWithSameEmail !== null && !$userWithSameEmail->id()->equals($userId)) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($newEmail->value());
        }

        $password = $command->getPassword() !== ''
            ? UserPassword::fromPlainText($command->getPassword())
            : $currentUser->password();

        $userToUpdate = new UserModel(
            $userId,
            new UserName($command->getName()),
            new UserEmail($command->getEmail()),
            $password,
            $command->getRole(),
            $command->getStatus(),
        );

        return $this->updateUserPort->update($userToUpdate);
    }
}
