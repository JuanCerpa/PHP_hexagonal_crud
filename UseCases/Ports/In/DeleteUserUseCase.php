<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\In;

use JuanCerpa\UseCases\Services\Dto\Commands\DeleteUserCommand;

interface DeleteUserUseCase
{
    public function execute(DeleteUserCommand $command): void;
}
