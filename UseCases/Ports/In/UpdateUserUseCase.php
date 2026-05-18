<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\In;

use JuanCerpa\UseCases\Services\Dto\Commands\UpdateUserCommand;
use JuanCerpa\Core\Models\UserModel;

interface UpdateUserUseCase
{
    public function execute(UpdateUserCommand $command): UserModel;
}
