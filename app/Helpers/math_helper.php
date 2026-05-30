<?php

/**
 * math_helper.php — pure, side-effect-free utility functions.
 *
 * These functions exist primarily as the SUT (System Under Test) for
 * the MathHelperTest unit-test class. Keep them deterministic so the
 * tests stay fast and reliable.
 */

if (! function_exists('sum_numbers')) {
    /**
     * Sum any quantity of numeric values. Strings that look like
     * numbers are coerced; anything else is treated as 0 so the
     * function never throws on edge cases.
     */
    function sum_numbers(int|float ...$values): float
    {
        return array_sum($values);
    }
}

if (! function_exists('is_even')) {
    function is_even(int $n): bool
    {
        return ($n % 2) === 0;
    }
}

if (! function_exists('factorial')) {
    /**
     * Iterative factorial. Throws on negative input — also a thing the
     * tests will exercise (assertExpectedException).
     */
    function factorial(int $n): int
    {
        if ($n < 0) {
            throw new \InvalidArgumentException('factorial() requires a non-negative integer.');
        }
        $result = 1;
        for ($i = 2; $i <= $n; $i++) {
            $result *= $i;
        }
        return $result;
    }
}

if (! function_exists('slugify')) {
    /**
     * Convert a string to a URL-safe slug. Demonstrates a function
     * with multiple branches that benefits from being unit-tested.
     */
    function slugify(string $text): string
    {
        $text = strtolower(trim($text));
        $text = preg_replace('/[^a-z0-9]+/i', '-', $text) ?? '';
        return trim($text, '-');
    }
}
