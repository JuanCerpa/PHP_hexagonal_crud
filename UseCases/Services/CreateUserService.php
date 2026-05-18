<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Services;

use JuanCerpa\UseCases\Ports\In\CreateUserUseCase;
use JuanCerpa\UseCases\Ports\Out\GetUserByEmailPort;
use JuanCerpa\UseCases\Ports\Out\SaveUserPort;
use JuanCerpa\UseCases\Services\Dto\Commands\CreateUserCommand;
use JuanCerpa\UseCases\Services\Mappers\UserApplicationMapper;
use JuanCerpa\Core\Exceptions\UserAlreadyExistsException;
use JuanCerpa\Core\Models\UserModel;
use JuanCerpa\Core\ValueObjects\UserEmail;

final class CreateUserService implements CreateUserUseCase
{
    public function __construct(
        private SaveUserPort $saveUserPort,
        private GetUserByEmailPort $getUserByEmailPort,
    ) {
    }

    public function execute(CreateUserCommand $command): UserModel
    {
        $email = new UserEmail($command->getEmail());
        $existingUser = $this->getUserByEmailPort->getByEmail($email);
        if ($existingUser !== null) {
            throw UserAlreadyExistsException::becauseEmailAlreadyExists($email->value());
        }

        $user = UserApplicationMapper::fromCreateCommandToModel($command);
        // Alta desde panel administrativo: queda operativo sin flujo de verificación de email.
        $user = $user->activate();

        return $this->saveUserPort->save($user);
    }
}
