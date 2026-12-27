<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultType\Tests;

use IanFlanagan\PhpResultType\Failure;
use IanFlanagan\PhpResultType\Success;
use IanFlanagan\PhpResultType\Tests\Fixtures\Quantity\NotPositive;
use IanFlanagan\PhpResultType\Value;
use PHPUnit\Framework\TestCase;

final class ValueTest extends TestCase
{
    public function test_every_result_is_a_value(): void
    {
        $this->assertInstanceOf(Value::class, Success::of(value: 1));
        $this->assertInstanceOf(Value::class, Failure::of(NotPositive::fromUnits(units: 0)));
    }

    public function test_every_error_a_failure_may_hold_is_a_value(): void
    {
        $this->assertInstanceOf(Value::class, NotPositive::fromUnits(units: 0));
    }
}
