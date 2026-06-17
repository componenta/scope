<?php

declare(strict_types=1);

namespace Componenta\Scope;

interface ScopeInterface
{
    public string $value { get; }

    public function matches(ScopeInterface $scope): bool;
}
