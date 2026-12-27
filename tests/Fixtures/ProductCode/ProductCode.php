<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultType\Tests\Fixtures\ProductCode;

use IanFlanagan\PhpResultType\Failure;
use IanFlanagan\PhpResultType\Success;
use IanFlanagan\PhpResultType\Value;
use NoDiscard;

final readonly class ProductCode implements Value
{
    private function __construct(public string $code)
    {
    }

    /**
     * @return Success<self>|Failure<ProductCodeErrorUnion>
     */
    #[NoDiscard]
    public static function parse(string $input): Success|Failure
    {
        if ($input === '') {
            return Failure::of(BlankProductCode::create());
        }

        if (preg_match('/^[A-Z]{3}-\d{4}$/', $input) !== 1) {
            return Failure::of(MalformedProductCode::fromInput($input));
        }

        return Success::of(new self($input));
    }
}
