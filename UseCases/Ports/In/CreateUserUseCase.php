<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\In;

use JuanCerpa\UseCases\Services\Dto\Commands\CreateUserCommand;
use JuanCerpa\Core\Models\UserModel;

interface CreateUserUseCase
{
    public function execute(CreateUserCommand $command): UserModel;
}
