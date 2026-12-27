<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

use NoDiscard;
use UnitEnum;

/**
 * The result of a function that made its value. A function that can fail returns
 * Success<T>|Failure<E>, a union closed by its two final classes. A caller tells the two apart
 * with instanceof, which keeps the type arguments, and PHPStan refuses a read of the value until
 * it has.
 *
 * The shared equality function compares two results by what they hold, so the value is one it can
 * compare: a value, an enum case, an array, a scalar or null, never a standard-library or
 * third-party object.
 *
 * @template-covariant T of Value|UnitEnum|array<array-key, mixed>|string|int|float|bool|null
 */
final readonly class Success implements Value
{
    /**
     * @param  T  $value
     */
    private function __construct(public Value|UnitEnum|array|string|int|float|bool|null $value)
    {
    }

    /**
     * @template V of Value|UnitEnum|array<array-key, mixed>|string|int|float|bool|null
     *
     * @param  V  $value
     * @return self<V>
     */
    #[NoDiscard]
    public static function of(Value|UnitEnum|array|string|int|float|bool|null $value): self
    {
        return new self($value);
    }
}
