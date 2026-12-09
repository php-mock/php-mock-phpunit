<?php

namespace phpmock\phpunit;

use phpmock\integration\MockDelegateFunctionBuilder;
use PHPUnit\Framework\Constraint\Constraint;

/**
 * Matches the delegate method, but describes itself with the mocked function's name.
 *
 * PHPUnit builds the message of a failed expectation from this description,
 * so it names the function instead of the internal delegate method.
 *
 * @license http://www.wtfpl.net/txt/copying/ WTFPL
 * @internal
 */
class FunctionNameConstraint extends Constraint
{
    /**
     * @var string The mocked function name.
     */
    private $functionName;

    /**
     * @param string $functionName The mocked function name.
     */
    public function __construct($functionName)
    {
        // PHPUnit 6 and 7 only
        if (method_exists(Constraint::class, '__construct')) {
            parent::__construct();
        }

        $this->functionName = $functionName;
    }

    protected function matches($other): bool
    {
        return is_string($other) && strtolower($other) === MockDelegateFunctionBuilder::METHOD;
    }

    public function toString(): string
    {
        return 'is "' . $this->functionName . '"';
    }
}
