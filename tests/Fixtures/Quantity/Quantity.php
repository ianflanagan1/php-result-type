<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultType\Tests\Fixtures\Quantity;

use IanFlanagan\PhpResultType\Failure;
use IanFlanagan\PhpResultType\Success;
use IanFlanagan\PhpResultType\Value;
use NoDiscard;

final readonly class Quantity implements Value
{
    private function __construct(public int $units)
    {
    }

    /**
     * @return Success<self>|Failure<QuantityErrorUnion>
     */
    #[NoDiscard]
    public static function parse(string $input): Success|Failure
    {
        if (preg_match('/^-?\d+$/', $input) !== 1) {
            return Failure::of(NotAWholeNumber::fromInput($input));
        }

        $units = (int) $input;

        if ($units <= 0) {
            return Failure::of(NotPositive::fromUnits($units));
        }

        return Success::of(new self($units));
    }
}
