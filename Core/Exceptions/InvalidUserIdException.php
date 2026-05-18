<?php

declare(strict_types=1);

namespace JuanCerpa\Core\Exceptions;

final class InvalidUserIdException extends \InvalidArgumentException
{
    public static function becauseValueIsEmpty(): self
    {
        return new self('El ID del usuario no puede estar vacío.');
    }
}
