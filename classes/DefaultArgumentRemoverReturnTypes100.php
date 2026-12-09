<?php

namespace phpmock\phpunit;

use phpmock\generator\MockFunctionGenerator;
use PHPUnit\Framework\MockObject\Invocation;
use PHPUnit\Framework\MockObject\Rule\InvocationOrder;
use ReflectionClass;

/**
 * Removes default arguments from the invocation.
 *
 * @author Markus Malkusch <markus@malkusch.de>
 * @link bitcoin:1335STSwu9hST4vcMRppEPgENMHD2r1REK Donations
 * @license http://www.wtfpl.net/txt/copying/ WTFPL
 * @internal
 */
class DefaultArgumentRemoverReturnTypes100 extends InvocationOrder
{
    /**
     * @SuppressWarnings(PHPMD)
     */
    public function invokedDo(Invocation $invocation): void
    {
    }

    /**
     * @SuppressWarnings(PHPMD)
     */
    public function matches(Invocation $invocation) : bool
    {
        $this->removeDefaultArguments($invocation);

        return false;
    }

    public function verify() : void
    {
    }

    /**
     * This method is not defined in the interface, but used in
     * PHPUnit_Framework_MockObject_InvocationMocker::hasMatchers().
     *
     * @return boolean
     * @see \PHPUnit_Framework_MockObject_InvocationMocker::hasMatchers()
     */
    public function hasMatchers()
    {
        return false;
    }

    public function toString() : string
    {
        return __CLASS__;
    }

    /**
     * Remove default arguments from the Invocation (hack)
     *
     * @SuppressWarnings(PHPMD)
     */
    private function removeDefaultArguments(Invocation $invocation)
    {
        if ($this->shouldRemoveDefaultArgumentsWithReflection($invocation)) {
            return;
        }

        $remover = function () {
            MockFunctionGenerator::removeDefaultArguments($this->parameters);
        };

        $remover->bindTo($invocation, Invocation::class)();
    }

    /**
     * Alternative to remove default arguments from StaticInvocation or its children (hack)
     *
     * @SuppressWarnings(PHPMD.StaticAccess)
     */
    public static function removeDefaultArgumentsWithReflection(Invocation $invocation): Invocation
    {
        if (!(new self())->shouldRemoveDefaultArgumentsWithReflection($invocation)) {
            return $invocation;
        }

        $reflection = new ReflectionClass($invocation);

        $reflectionReturnType = $reflection->getProperty('returnType');
        ReflectionHelper::setAccessible($reflectionReturnType);

        $reflectionIsOptional = $reflection->getProperty('isReturnTypeNullable');
        ReflectionHelper::setAccessible($reflectionIsOptional);

        $returnType = $reflectionReturnType->getValue($invocation);

        if ($reflectionIsOptional->getValue($invocation)) {
            $returnType = '?' . $returnType;
        }

        $parameters = $invocation->parameters();
        MockFunctionGenerator::removeDefaultArguments($parameters);

        $arguments = [
            $invocation->className(),
            $invocation->methodName(),
            $parameters,
            $returnType,
            $invocation->object(),
        ];

        // PHPUnit 10 and 11 only
        if ($reflection->hasProperty('proxiedCall')) {
            $reflectionIsProxied = $reflection->getProperty('proxiedCall');
            ReflectionHelper::setAccessible($reflectionIsProxied);

            $arguments[] = false;
            $arguments[] = $reflectionIsProxied->getValue($invocation);
        }

        return new Invocation(...$arguments);
    }

    protected function shouldRemoveDefaultArgumentsWithReflection(Invocation $invocation)
    {
        return method_exists($invocation, 'parameters');
    }
}
