<?php

namespace Tests\Unit;

use CodeIgniter\Test\CIUnitTestCase;

/**
 * MathHelperTest — pure unit tests against app/Helpers/math_helper.php.
 *
 * "Unit" means: NO database, NO HTTP, NO framework state. Just function
 * input → function output. These tests run in single-digit milliseconds
 * because there's nothing to bootstrap.
 *
 * @internal
 */
final class MathHelperTest extends CIUnitTestCase
{
    protected function setUp(): void
    {
        parent::setUp();
        helper('math');
    }

    // -----------------------------------------------------------------
    // sum_numbers
    // -----------------------------------------------------------------
    public function testSumOfTwoIntegers(): void
    {
        $this->assertSame(7.0, sum_numbers(3, 4));
    }

    public function testSumWithMixedTypes(): void
    {
        $this->assertEqualsWithDelta(6.5, sum_numbers(1, 2.5, 3), 0.0001);
    }

    public function testSumOfNoArgumentsIsZero(): void
    {
        $this->assertSame(0.0, (float) sum_numbers());
    }

    // -----------------------------------------------------------------
    // is_even
    // -----------------------------------------------------------------
    public function testIsEvenReturnsTrueFor4(): void
    {
        $this->assertTrue(is_even(4));
    }

    public function testIsEvenReturnsFalseFor7(): void
    {
        $this->assertFalse(is_even(7));
    }

    // -----------------------------------------------------------------
    // factorial
    // -----------------------------------------------------------------
    public function testFactorialOfZeroIsOne(): void
    {
        $this->assertSame(1, factorial(0));
    }

    public function testFactorialOfFiveIsOneTwenty(): void
    {
        $this->assertSame(120, factorial(5));
    }

    public function testFactorialOfNegativeThrows(): void
    {
        // PHPUnit pattern for "this MUST raise an exception" — set
        // expectations BEFORE the offending call.
        $this->expectException(\InvalidArgumentException::class);
        factorial(-1);
    }

    // -----------------------------------------------------------------
    // slugify
    // -----------------------------------------------------------------
    public function testSlugifyBasicSentence(): void
    {
        $this->assertSame('hello-world', slugify('Hello World!'));
    }

    public function testSlugifyCollapsesPunctuation(): void
    {
        $this->assertSame('php-8-rocks', slugify('   PHP 8 — rocks!!!  '));
    }

    public function testSlugifyEmptyString(): void
    {
        $this->assertSame('', slugify('   '));
    }
}
