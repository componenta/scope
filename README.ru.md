# Componenta Scope

Общие контракты и объекты значений для областей выполнения Componenta.

Пакет нужен, когда компонент фреймворка должен объявить или проверить, где он может выполняться: HTTP, CLI, WebSocket, очередь или область конкретного пакета.

## Установка

```bash
composer require componenta/scope
```

## Что предоставляет пакет

- `ScopeInterface`: маркер области выполнения со строковым `value` и методом сравнения `matches()`.
- `ScopedInterface`: реализуется объектами, которые открывают коллекцию `Scopes`.
- `Scopes`: непустая иммутабельная коллекция значений `ScopeInterface`.
- `ScopeName`: финальный объект значения для пользовательских строковых областей, когда enum отдельного пакета не нужен.

Конкретные enum должны жить в пакете, которому принадлежит режим выполнения. Например, `componenta/app` предоставляет `Componenta\App\Scope`, а `componenta/interceptor` предоставляет `Componenta\Interceptor\Scope`.

## Определение областей

```php
use Componenta\Scope\ScopeInterface;

enum AppScope: string implements ScopeInterface
{
    case HTTP = 'http';
    case CLI = 'cli';

    public function matches(ScopeInterface $scope): bool
    {
        return $this->value === $scope->value;
    }
}
```

Для разовых областей:

```php
use Componenta\Scope\ScopeName;

$scope = new ScopeName('worker');
```

## Объекты с ограничением по области

```php
use Componenta\Scope\ScopedInterface;
use Componenta\Scope\Scopes;

final class HttpOnlyService implements ScopedInterface
{
    public Scopes $scopes {
        get => Scopes::of(AppScope::HTTP);
    }
}
```

## Сравнение

```php
$scopes = Scopes::of(AppScope::HTTP, AppScope::CLI);

$scopes->contains(new ScopeName('http')); // true
$scopes->contains(new ScopeName('queue')); // false

$other = Scopes::of(new ScopeName('worker'), new ScopeName('cli'));
$scopes->containsAny($other); // true
```

`Scopes::from()` принимает любой iterable из значений `ScopeInterface` и отклоняет пустой iterable.

В `$scopes->items` и при обходе коллекции ключи идут подряд с нуля. Конструктор, `of()` и `from()` сохраняют порядок и повторы, отбрасывая имена аргументов и ключи исходной последовательности.

## Ошибки

- `InvalidScopeException`: бросается, когда `ScopeName` получает пустое значение или `Scopes::from()` получает значение не из `ScopeInterface`.
- `EmptyScopesException`: бросается, когда `Scopes::from()` получает пустой iterable.
