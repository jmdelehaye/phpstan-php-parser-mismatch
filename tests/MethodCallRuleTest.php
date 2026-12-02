<?php

declare(strict_types=1);

namespace App\Tests;

use App\MethodCallRule;
use PHPStan\Rules\Rule;
use PHPStan\Testing\RuleTestCase;

/** @extends RuleTestCase<MethodCallRule> */
final class MethodCallRuleTest extends RuleTestCase
{
    protected function getRule(): Rule
    {
        return new MethodCallRule();
    }

    public function testRule(): void
    {
        $this->analyse([__DIR__ . '/data/method-call.php'], [['Method call.', 4]]);
    }
}
