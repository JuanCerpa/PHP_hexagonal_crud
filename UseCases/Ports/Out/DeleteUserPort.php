<?php

declare(strict_types=1);

namespace JuanCerpa\UseCases\Ports\Out;

use JuanCerpa\Core\ValueObjects\UserId;

interface DeleteUserPort
{
    public function delete(UserId $userId): void;
}
