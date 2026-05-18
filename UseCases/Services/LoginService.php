<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Services;

use JuanCerpa\UseCases\Ports\In\LoginUseCase;
use JuanCerpa\UseCases\Ports\Out\GetUserByEmailPort;
use JuanCerpa\UseCases\Services\Dto\Commands\LoginCommand;
use JuanCerpa\Core\Enums\UserStatusEnum;
use JuanCerpa\Core\Exceptions\InvalidCredentialsException;
use JuanCerpa\Core\Models\UserModel;
use JuanCerpa\Core\ValueObjects\UserEmail;

final class LoginService implements LoginUseCase
{
    public function __construct(
        private GetUserByEmailPort $getUserByEmailPort,
    ) {
    }

    public function execute(LoginCommand $command): UserModel
    {
        $email = new UserEmail($command->getEmail());
        $user = $this->getUserByEmailPort->getByEmail($email);
        if ($user === null || !$user->password()->verifyPlain($command->getPassword())) {
            throw InvalidCredentialsException::becauseCredentialsAreInvalid();
        }

        if ($user->status() !== UserStatusEnum::ACTIVE) {
            throw InvalidCredentialsException::becauseUserIsNotActive();
        }

        return $user;
    }
}
