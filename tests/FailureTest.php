<?php

declare(strict_types=1);

namespace IanFlanagan\PhpResultType\Tests;

use IanFlanagan\PhpResultType\Failure;
use IanFlanagan\PhpResultType\Tests\Fixtures\ProductCode\BlankProductCode;
use IanFlanagan\PhpResultType\Tests\Fixtures\ProductCode\MalformedProductCode;
use IanFlanagan\PhpResultType\Tests\Fixtures\Quantity\NotPositive;
use PHPUnit\Framework\TestCase;

final class FailureTest extends TestCase
{
    public function test_a_failure_holds_the_error_it_was_made_with(): void
    {
        $this->assertSame('abc', Failure::of(MalformedProductCode::fromInput('abc'))->error->input);
        $this->assertSame(-2, Failure::of(NotPositive::fromUnits(units: -2))->error->units);
    }

    public function test_a_failure_may_hold_an_error_that_carries_nothing(): void
    {
        $this->assertInstanceOf(BlankProductCode::class, Failure::of(BlankProductCode::create())->error);
    }
}
