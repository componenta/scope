<?php

declare(strict_types=1);

namespace Componenta\Scope;

use Componenta\Scope\Exception\InvalidScopeException;

final readonly class ScopeName implements ScopeInterface
{
    public string $value;

    public function __construct(string $value)
    {
        if ($value === '') {
            throw InvalidScopeException::emptyName();
        }

        $this->value = $value;
    }

    public function matches(ScopeInterface $scope): bool
    {
        return $this->value === $scope->value;
    }
}
