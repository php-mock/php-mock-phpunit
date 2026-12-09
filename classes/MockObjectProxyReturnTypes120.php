<?php

namespace phpmock\phpunit;

use phpmock\integration\MockDelegateFunctionBuilder;
use PHPUnit\Framework\Constraint\Constraint;
use PHPUnit\Framework\MockObject\Builder\InvocationMocker as BuilderInvocationMocker;
use PHPUnit\Framework\MockObject\InvocationJournal;
use PHPUnit\Framework\MockObject\InvocationStubber;
use PHPUnit\Framework\MockObject\InvocationHandler;
use PHPUnit\Framework\MockObject\MockObject;
use PHPUnit\Framework\MockObject\Rule\InvocationOrder;
use PHPUnit\Framework\MockObject\Runtime\PropertyHook;

/**
 * Proxy for PHPUnit's PHPUnit_Framework_MockObject_MockObject.
 *
 * @author Markus Malkusch <markus@malkusch.de>
 * @link bitcoin:1335STSwu9hST4vcMRppEPgENMHD2r1REK Donations
 * @license http://www.wtfpl.net/txt/copying/ WTFPL
 * @internal
 */
class MockObjectProxyReturnTypes120 implements MockObject
{
    /**
     * @var MockObject $mockObject The mock object.
     */
    private $mockObject;

    /**
     * @var string|null $functionName The mocked function name.
     */
    private $functionName;

    /**
     * Inject the subject.
     *
     * @param MockObject  $mockObject   The subject.
     * @param string|null $functionName The mocked function name.
     */
    public function __construct(MockObject $mockObject, $functionName = null)
    {
        $this->mockObject = $mockObject;
        $this->functionName = $functionName;
    }

    /**
     * @SuppressWarnings(PHPMD)
     */
    // @codingStandardsIgnoreStart
    public function __phpunit_getInvocationHandler(): InvocationHandler
    {
        return $this->mockObject->__phpunit_getInvocationHandler();
    }

    /**
     * @SuppressWarnings(PHPMD)
     */
    // @codingStandardsIgnoreStart
    public function __phpunit_setOriginalObject(object $originalObject) : void
    {
        // @codingStandardsIgnoreEnd
        $this->mockObject->__phpunit_setOriginalObject($originalObject);
    }

    /**
     * @SuppressWarnings(PHPMD)
     */
    // @codingStandardsIgnoreStart
    public function __phpunit_verify(bool $unsetInvocationMocker = true) : void
    {
        // @codingStandardsIgnoreEnd
        $this->mockObject->__phpunit_verify($unsetInvocationMocker);
    }

    public function expects(InvocationOrder $matcher) : BuilderInvocationMocker
    {
        $method = $this->functionName === null
            ? MockDelegateFunctionBuilder::METHOD
            : new FunctionNameConstraint($this->functionName);

        return $this->mockObject->expects($matcher)->method($method);
    }

    public function method(Constraint|PropertyHook|string $constraint): InvocationStubber
    {
        if ($this->functionName !== null
            && is_string($constraint)
            && strtolower($constraint) === strtolower($this->functionName)
        ) {
            $constraint = MockDelegateFunctionBuilder::METHOD;
        }

        return $this->mockObject->method($constraint);
    }

    /**
     * Part of the contract since PHPUnit 13.4.
     */
    public function recordInvocationsIn(
        InvocationJournal $journal,
        ?string $label = null,
        array $methodLabels = []
    ) : void {
        $this->mockObject->recordInvocationsIn($journal, $label, $methodLabels);
    }

    /**
     * This method is not part of the contract but was found in
     * PHPUnit's mocked_class.tpl.dist.
     *
     * @SuppressWarnings(PHPMD)
     */
    // @codingStandardsIgnoreStart
    public function __phpunit_hasMatchers() : bool
    {
        // @codingStandardsIgnoreEnd
        return $this->mockObject->__phpunit_hasMatchers();
    }

    /**
     * @SuppressWarnings(PHPMD)
     */
    // @codingStandardsIgnoreStart
    public function __phpunit_setReturnValueGeneration(bool $returnValueGeneration) : void
    {
        // @codingStandardsIgnoreEnd
        $this->mockObject->__phpunit_setReturnValueGeneration($returnValueGeneration);
    }
}
