<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultType\Tests\Fixtures\ProductCode;

use IanFlanagan\PhpResultType\ResultErrorInterface;

/**
 * @phpstan-sealed BlankProductCode|MalformedProductCode
 */
interface ProductCodeErrorUnion extends ResultErrorInterface
{
}
