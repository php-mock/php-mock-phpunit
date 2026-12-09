<?php

namespace phpmock\phpunit;

use PHPUnit\Framework\TestCase;

/**
 * Tests autoload.php.
 *
 * @license http://www.wtfpl.net/txt/copying/ WTFPL
 */
class AutoloadTest extends TestCase
{

    /**
     * Tests that autoload.php can run again after it was already executed,
     * as it happens when the file was executed by an opcache preload script.
     */
    public function testAutoloadCanBeExecutedTwice()
    {
        $errors = [];
        set_error_handler(function ($errno, $errstr) use (&$errors) {
            $errors[] = $errstr;
            return true;
        });

        try {
            require __DIR__ . '/../autoload.php';
        } finally {
            restore_error_handler();
        }

        $this->assertSame([], $errors);
        $this->assertTrue(class_exists(MockDisabler::class, false));
        $this->assertTrue(class_exists(MockObjectProxy::class, false));
        $this->assertTrue(class_exists(DefaultArgumentRemover::class, false));
    }
}
