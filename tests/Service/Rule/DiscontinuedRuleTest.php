<?php

namespace App\Tests\Service\Rule;

use App\Service\Rule\DiscontinuedRule;
use PHPUnit\Framework\TestCase;

class DiscontinuedRuleTest extends TestCase
{
    private DiscontinuedRule $rule;

    protected function setUp(): void
    {
        $this->rule = new DiscontinuedRule();
    }

    public function testShouldSetDiscontinuedDateWhenDiscontinuedIsYes(): void
    {
        $item = [
            'Product Code' => 'P0001',
            'Discontinued' => 'yes',
        ];

        $result = $this->rule->apply($item);

        $this->assertArrayHasKey('discontinued_date', $result);
        $this->assertEquals(date('Y-m-d'), $result['discontinued_date']);
    }

    public function testShouldSetDiscontinuedDateWhenDiscontinuedIsYesUpperCase(): void
    {
        $item = [
            'Product Code' => 'P0001',
            'Discontinued' => 'YES',
        ];

        $result = $this->rule->apply($item);

        $this->assertArrayHasKey('discontinued_date', $result);
        $this->assertEquals(date('Y-m-d'), $result['discontinued_date']);
    }

    public function testShouldNotSetDiscontinuedDateWhenDiscontinuedIsEmpty(): void
    {
        $item = [
            'Product Code' => 'P0001',
            'Discontinued' => '',
        ];

        $result = $this->rule->apply($item);

        $this->assertArrayNotHasKey('discontinued_date', $result);
    }

    public function testShouldNotSetDiscontinuedDateWhenDiscontinuedIsNo(): void
    {
        $item = [
            'Product Code' => 'P0001',
            'Discontinued' => 'no',
        ];

        $result = $this->rule->apply($item);

        $this->assertArrayNotHasKey('discontinued_date', $result);
    }
}


