<?php

/**
 * Creates the alias unless the name is already declared.
 *
 * The file can run more than once in the same process, e.g. when it was
 * already executed by an opcache preload script, so redeclaring must be avoided.
 */
$classAlias = static function ($original, $alias) {
    if (! class_exists($alias, false) && ! interface_exists($alias, false)) {
        class_alias($original, $alias);
    }
};

if (class_exists(\PHPUnit\Framework\MockObject\Rule\InvocationOrder::class)) {
    $classAlias(
        \PHPUnit\Framework\MockObject\Rule\InvocationOrder::class,
        \PHPUnit\Framework\MockObject\Matcher\Invocation::class
    );
} elseif (! interface_exists(\PHPUnit\Framework\MockObject\Matcher\Invocation::class)) {
    $classAlias(
        \PHPUnit_Framework_MockObject_Matcher_Invocation::class,
        \PHPUnit\Framework\MockObject\Matcher\Invocation::class
    );
}

if (! interface_exists(\PHPUnit\Framework\MockObject\Invocation::class)
    && interface_exists(\PHPUnit_Framework_MockObject_Invocation::class)
) {
    $classAlias(
        \PHPUnit_Framework_MockObject_Invocation::class,
        \PHPUnit\Framework\MockObject\Invocation::class
    );
}

if (! interface_exists(\PHPUnit\Framework\MockObject\MockObject::class)) {
    $classAlias(
        \PHPUnit_Framework_MockObject_MockObject::class,
        \PHPUnit\Framework\MockObject\MockObject::class
    );
}

if (! class_exists(\PHPUnit\Framework\MockObject\Builder\InvocationMocker::class)) {
    if (interface_exists(\PHPUnit\Framework\MockObject\InvocationMocker::class)) {
        $classAlias(
            \PHPUnit\Framework\MockObject\InvocationMocker::class,
            \PHPUnit\Framework\MockObject\Builder\InvocationMocker::class
        );
    } elseif (class_exists(\PHPUnit\Framework\MockObject\InvocationStubberImplementation::class)) {
        $classAlias(
            \PHPUnit\Framework\MockObject\InvocationStubberImplementation::class,
            \PHPUnit\Framework\MockObject\Builder\InvocationMocker::class
        );
    } else {
        $classAlias(
            \PHPUnit_Framework_MockObject_Builder_InvocationMocker::class,
            \PHPUnit\Framework\MockObject\Builder\InvocationMocker::class
        );
    }
}

if (class_exists(\PHPUnit\Framework\MockObject\Rule\MethodName::class)) {
    $classAlias(
        \PHPUnit\Framework\MockObject\Rule\MethodName::class,
        \PHPUnit\Framework\MockObject\Matcher\MethodName::class
    );
}

if (! class_exists(\PHPUnit\Framework\MockObject\Matcher\MethodName::class)) {
    $classAlias(
        \PHPUnit_Framework_MockObject_Matcher_MethodName::class,
        \PHPUnit\Framework\MockObject\Matcher\MethodName::class
    );
}

if (! class_exists(\PHPUnit\Framework\MockObject\InvocationHandler::class)
    && ! interface_exists(\PHPUnit\Framework\MockObject\Stub\MatcherCollection::class)
) {
    $classAlias(
        \PHPUnit_Framework_MockObject_Stub_MatcherCollection::class,
        \PHPUnit\Framework\MockObject\Stub\MatcherCollection::class
    );
}

if (! class_exists(\PHPUnit\Framework\MockObject\InvocationHandler::class)
    && ! class_exists(\PHPUnit\Framework\MockObject\InvocationMocker::class)
) {
    $classAlias(
        \PHPUnit_Framework_MockObject_InvocationMocker::class,
        \PHPUnit\Framework\MockObject\InvocationMocker::class
    );
}

$hasVersion = class_exists(\PHPUnit\Runner\Version::class);

if ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '10.0.0') >= 0
) {
    $classAlias(
        phpmock\phpunit\MockDisablerPHPUnit10::class,
        phpmock\phpunit\MockDisabler::class
    );
} elseif ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '7.0.0') >= 0
) {
    if (! class_exists(\PHPUnit\Framework\BaseTestListener::class)) {
        include __DIR__ . '/compatibility/BaseTestListener.php';
    }
    $classAlias(
        phpmock\phpunit\MockDisablerPHPUnit7::class,
        phpmock\phpunit\MockDisabler::class
    );
} else {
    $classAlias(
        phpmock\phpunit\MockDisablerPHPUnit6::class,
        phpmock\phpunit\MockDisabler::class
    );
}

if ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '13.4.0') >= 0
) {
    $classAlias(\phpmock\phpunit\DefaultArgumentRemoverReturnTypes120::class, \phpmock\phpunit\DefaultArgumentRemover::class);
    $classAlias(\phpmock\phpunit\MockObjectProxyReturnTypes134::class, \phpmock\phpunit\MockObjectProxy::class);
} elseif ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '12.0.0') >= 0
) {
    $classAlias(\phpmock\phpunit\DefaultArgumentRemoverReturnTypes120::class, \phpmock\phpunit\DefaultArgumentRemover::class);
    $classAlias(\phpmock\phpunit\MockObjectProxyReturnTypes120::class, \phpmock\phpunit\MockObjectProxy::class);
} elseif ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '10.0.0') >= 0
) {
    $classAlias(\phpmock\phpunit\DefaultArgumentRemoverReturnTypes100::class, \phpmock\phpunit\DefaultArgumentRemover::class);
    $classAlias(\phpmock\phpunit\MockObjectProxyReturnTypes100::class, \phpmock\phpunit\MockObjectProxy::class);
} elseif ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '8.4.0') >= 0
) {
    $classAlias(\phpmock\phpunit\DefaultArgumentRemoverReturnTypes84::class, \phpmock\phpunit\DefaultArgumentRemover::class);
    $classAlias(\phpmock\phpunit\MockObjectProxyReturnTypes84::class, \phpmock\phpunit\MockObjectProxy::class);
} elseif ($hasVersion
    && version_compare(\PHPUnit\Runner\Version::id(), '8.1.0') >= 0
) {
    $classAlias(\phpmock\phpunit\DefaultArgumentRemoverReturnTypes::class, \phpmock\phpunit\DefaultArgumentRemover::class);
    $classAlias(\phpmock\phpunit\MockObjectProxyReturnTypes::class, \phpmock\phpunit\MockObjectProxy::class);
} else {
    $classAlias(\phpmock\phpunit\DefaultArgumentRemoverNoReturnTypes::class, \phpmock\phpunit\DefaultArgumentRemover::class);
    $classAlias(\phpmock\phpunit\MockObjectProxyNoReturnTypes::class, \phpmock\phpunit\MockObjectProxy::class);
}

unset($classAlias);
