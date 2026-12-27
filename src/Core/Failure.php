<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultObject\Core;

use NoDiscard;

/**
 * The result of a function that made no value, holding why. A caller matches exhaustively on the
 * error's own sealed family, or returns the Failure as it is.
 *
 * @template-covariant E of ResultErrorInterface
 */
final readonly class Failure implements Value
{
    /**
     * @param  E  $error
     */
    private function __construct(public ResultErrorInterface $error)
    {
    }

    /**
     * @template F of ResultErrorInterface
     *
     * @param  F  $error
     * @return self<F>
     */
    #[NoDiscard]
    public static function of(ResultErrorInterface $error): self
    {
        return new self($error);
    }
}
