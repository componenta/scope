<?php

declare(strict_types=1);

namespace Componenta\Scope\Exception;

use InvalidArgumentException;

final class EmptyScopesException extends InvalidArgumentException implements ExceptionInterface
{
    public static function create(): self
    {
        return new self('Scopes collection cannot be empty.');
    }
}
