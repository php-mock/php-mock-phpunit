<?php

namespace phpmock\phpunit;

use phpmock\AbstractMockTestCase;
use phpmock\Deactivatable;
use PHPUnit\Framework\ExpectationFailedException;

/**
 * Tests PHPMock.
 *
 * @author Markus Malkusch <markus@malkusch.de>
 * @link bitcoin:1335STSwu9hST4vcMRppEPgENMHD2r1REK Donations
 * @license http://www.wtfpl.net/txt/copying/ WTFPL
 * @see PHPMock
 */
class PHPMockTest extends AbstractMockTestCase
{

    use PHPMock;

    protected function defineFunction($namespace, $functionName)
    {
        self::defineFunctionMock($namespace, $functionName);
    }

    protected function mockFunction($namespace, $functionName, callable $function)
    {
        $this->getFunctionStub($namespace, $functionName)->willReturnCallback($function);
    }

    protected function disableMocks()
    {
    }

    /**
     * Tests building a mock with arguments.
     *
     * @test
     */
    public function testFunctionMockWithArguments()
    {
        $time = $this->getFunctionMock(__NAMESPACE__, "sqrt");
        $time->expects($this->once())->with(9)->willReturn(2);

        $this->assertEquals(2, sqrt(9));
    }

    public function testFunctionMockReturnValue()
    {
        $this->getFunctionMock(__NAMESPACE__, "time")->expects($this->once())->willReturn(3);

        $this->assertSame(3, time());
    }

    public function testFunctionStub()
    {
        $this->getFunctionStub(__NAMESPACE__, "rand")->willReturn(4);

        $this->assertSame(4, rand());
        $this->assertSame(4, rand());
    }

    public function testFunctionStubWithArguments()
    {
        $this->getFunctionStub(__NAMESPACE__, "str_repeat")->willReturnCallback(
            function ($string, $times) {
                return "$times x $string";
            }
        );

        $this->assertSame("3 x a", str_repeat("a", 3));
    }

    public function testFunctionStubIsNotVerified()
    {
        $this->getFunctionStub(__NAMESPACE__, "getmypid")->willReturn(1);

        $this->assertTrue(true);
    }

    public function testFunctionMockMethodWithFunctionName()
    {
        if (! method_exists(MockObjectProxy::class, 'method')) {
            $this->markTestSkipped('MockObjectProxy::method() requires PHPUnit 12 or newer.');
        }

        $this->getFunctionMock(__NAMESPACE__, "mt_rand")->method("mt_rand")->willReturn(5);

        $this->assertSame(5, mt_rand());
    }

    public function testFunctionMockMethodWithFunctionNameInDifferentCase()
    {
        if (! method_exists(MockObjectProxy::class, 'method')) {
            $this->markTestSkipped('MockObjectProxy::method() requires PHPUnit 12 or newer.');
        }

        $this->getFunctionMock(__NAMESPACE__, "lcg_value")->method("LCG_VALUE")->willReturn(0.5);

        $this->assertSame(0.5, lcg_value());
    }

    /**
     * Tests failing an expectation.
     *
     * @test
     */
    public function testFunctionMockFailsExpectation()
    {
        try {
            $time = $this->getFunctionMock(__NAMESPACE__, "time");
            $time->expects($this->once());

            $time->__phpunit_verify();
            $this->fail("Expectation should fail");
        } catch (ExpectationFailedException $e) {
            time(); // satisfy the expectation
        }
    }

    public function testFunctionMockFailureMessageNamesTheFunction()
    {
        $time = $this->getFunctionMock(__NAMESPACE__, "time");
        $time->expects($this->once());

        try {
            $time->__phpunit_verify();
            $this->fail("Expectation should fail");
        } catch (ExpectationFailedException $e) {
            time(); // satisfy the expectation
        }

        $this->assertTrue(strpos($e->getMessage(), 'method name is "time"') !== false, $e->getMessage());
    }

    /**
     * Register a Deactivatable for a tear down.
     *
     * @test
     */
    public function testRegisterForTearDownRegistered()
    {
        $obj = new \stdClass();
        $obj->count = 0;

        $class = new class ($obj) implements Deactivatable
        {
            private $obj;

            public function __construct($obj)
            {
                $this->obj = $obj;
            }

            public function disable()
            {
                ++$this->obj->count;
            }
        };
        $this->registerForTearDown($class);

        self::assertSame(0, $obj->count);

        return $obj;
    }

    /**
     * Check the Deactivatable was executed on a tear down of dependent test.
     *
     * @test
     *
     * @depends testRegisterForTearDownRegistered
     */
    #[\PHPUnit\Framework\Attributes\Depends('testRegisterForTearDownRegistered')]
    public function testRegisterForTearDownExecuted($obj)
    {
        self::assertSame(1, $obj->count);

        return $obj;
    }

    /**
     * Check the Deactivatable was unregistered after executing, so it is not executed again.
     *
     * @test
     *
     * @depends testRegisterForTearDownExecuted
     */
    #[\PHPUnit\Framework\Attributes\Depends('testRegisterForTearDownExecuted')]
    public function testRegisterForTearDownRemoved($obj)
    {
        self::assertSame(1, $obj->count);
    }
}
