<?php

declare(strict_types=1);

namespace Componenta\Scope\Exception;

use InvalidArgumentException;

final class InvalidScopeException extends InvalidArgumentException implements ExceptionInterface
{
    public static function emptyName(): self
    {
        return new self('Scope name cannot be empty.');
    }

    public static function forValue(mixed $value): self
    {
        return new self(sprintf(
            'Scope value must implement %s, got %s.',
            \Componenta\Scope\ScopeInterface::class,
            get_debug_type($value),
        ));
    }
}
