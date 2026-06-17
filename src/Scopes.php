<?php

declare(strict_types=1);

namespace Componenta\Scope;

use Componenta\Scope\Exception\EmptyScopesException;
use Componenta\Scope\Exception\InvalidScopeException;
use Countable;
use IteratorAggregate;
use Traversable;

/**
 * @implements IteratorAggregate<int, ScopeInterface>
 */
final readonly class Scopes implements Countable, IteratorAggregate
{
    /**
     * @var non-empty-list<ScopeInterface>
     */
    public array $items;

    public function __construct(ScopeInterface $first, ScopeInterface ...$rest)
    {
        $this->items = [$first, ...$rest];
    }

    public static function of(ScopeInterface $first, ScopeInterface ...$rest): self
    {
        return new self($first, ...$rest);
    }

    /**
     * @param iterable<ScopeInterface> $scopes
     */
    public static function from(iterable $scopes): self
    {
        $items = [];

        foreach ($scopes as $scope) {
            if (!$scope instanceof ScopeInterface) {
                throw InvalidScopeException::forValue($scope);
            }

            $items[] = $scope;
        }

        if ($items === []) {
            throw EmptyScopesException::create();
        }

        /** @var non-empty-list<ScopeInterface> $items */
        return new self(array_shift($items), ...$items);
    }

    public function contains(ScopeInterface $scope): bool
    {
        foreach ($this->items as $item) {
            if ($scope->matches($item)) {
                return true;
            }
        }

        return false;
    }

    public function containsAny(self $scopes): bool
    {
        foreach ($scopes as $scope) {
            if ($this->contains($scope)) {
                return true;
            }
        }

        return false;
    }

    public function count(): int
    {
        return count($this->items);
    }

    public function getIterator(): Traversable
    {
        yield from $this->items;
    }
}
