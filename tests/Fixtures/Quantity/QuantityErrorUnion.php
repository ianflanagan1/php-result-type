<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultType\Tests\Fixtures\Quantity;

use IanFlanagan\PhpResultType\ResultErrorInterface;

/**
 * @phpstan-sealed NotAWholeNumber|NotPositive
 */
interface QuantityErrorUnion extends ResultErrorInterface
{
}
