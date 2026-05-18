<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\In;

use JuanCerpa\UseCases\Services\Dto\Commands\LoginCommand;
use JuanCerpa\Core\Models\UserModel;

interface LoginUseCase
{
    public function execute(LoginCommand $command): UserModel;
}
