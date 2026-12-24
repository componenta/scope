<?php

declare(strict_types=1);

use Componenta\Scope\Exception\EmptyScopesException;
use Componenta\Scope\Exception\InvalidScopeException;
use Componenta\Scope\ScopeInterface;
use Componenta\Scope\ScopeName;
use Componenta\Scope\Scopes;

enum TestScope: string implements ScopeInterface
{
    case HTTP = 'http';
    case CLI = 'cli';

    public function matches(ScopeInterface $scope): bool
    {
        return $this->value === $scope->value;
    }
}

describe('ScopeName', function () {
    it('matches another scope by value', function () {
        expect((new ScopeName('http'))->matches(TestScope::HTTP))->toBeTrue()
            ->and((new ScopeName('http'))->matches(TestScope::CLI))->toBeFalse();
    });

    it('rejects empty names', function () {
        expect(fn () => new ScopeName(''))->toThrow(InvalidScopeException::class);
    });
});

describe('Scopes', function () {
    it('keeps an ordered list including duplicates with named arguments', function (Scopes $scopes) {
        $expected = [TestScope::HTTP, TestScope::CLI, TestScope::HTTP];

        expect($scopes->items)->toBe($expected)
            ->and(iterator_to_array($scopes))->toBe($expected);
    })->with([
        'constructor' => fn () => new Scopes(TestScope::HTTP, console: TestScope::CLI, again: TestScope::HTTP),
        'factory' => fn () => Scopes::of(TestScope::HTTP, console: TestScope::CLI, again: TestScope::HTTP),
        'unpacked keys' => fn () => Scopes::of(TestScope::HTTP, ...['cli' => TestScope::CLI, 'http' => TestScope::HTTP]),
        'argument named rest' => fn () => new Scopes(TestScope::HTTP, TestScope::CLI, rest: TestScope::HTTP),
    ]);

    it('contains a matching scope', function () {
        $scopes = Scopes::of(TestScope::HTTP, TestScope::CLI);

        expect($scopes->contains(new ScopeName('http')))->toBeTrue()
            ->and($scopes->contains(new ScopeName('websocket')))->toBeFalse();
    });

    it('detects intersection with another scope collection', function () {
        $left = Scopes::of(TestScope::HTTP, TestScope::CLI);
        $right = Scopes::of(new ScopeName('websocket'), new ScopeName('cli'));

        expect($left->containsAny($right))->toBeTrue()
            ->and($left->containsAny(Scopes::of(new ScopeName('worker'))))->toBeFalse();
    });

    it('creates from an iterable', function () {
        $scopes = Scopes::from((static function (): iterable {
            yield TestScope::HTTP;
            yield new ScopeName('websocket');
        })());

        expect($scopes)->toHaveCount(2)
            ->and($scopes->contains(TestScope::HTTP))->toBeTrue()
            ->and($scopes->contains(new ScopeName('websocket')))->toBeTrue();
    });

    it('rejects empty iterables', function () {
        expect(fn () => Scopes::from([]))->toThrow(EmptyScopesException::class);
    });

    it('rejects non-scope values in iterables', function () {
        expect(fn () => Scopes::from(['http']))->toThrow(InvalidScopeException::class);
    });
});
