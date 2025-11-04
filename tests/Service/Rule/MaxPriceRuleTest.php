<?php

namespace App\Tests\Service\Rule;

use App\Service\CurrencyConverter;
use App\Service\Rule\MaxPriceRule;
use PHPUnit\Framework\TestCase;

class MaxPriceRuleTest extends TestCase
{
    private MaxPriceRule $rule;
    private CurrencyConverter $converter;

    protected function setUp(): void
    {
        // Use 1.27 as exchange rate (1 GBP = 1.27 USD)
        $this->converter = new CurrencyConverter(1.27);
        $this->rule = new MaxPriceRule($this->converter);
    }

    public function testShouldSkipWhenPriceOver1000Usd(): void
    {
        // £787.40 GBP * 1.27 = $1000 USD, so £787.41 should be > $1000 USD
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '787.41', // £787.41 * 1.27 = $1000.01 USD
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Price over $1000 USD: skipping item.');

        $this->rule->apply($item);
    }

    public function testShouldPassWhenPriceExactly1000Usd(): void
    {
        // £787.40 GBP * 1.27 = $1000.00 USD
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '787.40',
        ];

        $result = $this->rule->apply($item);
        $this->assertEquals($item, $result);
    }

    public function testShouldPassWhenPriceUnder1000Usd(): void
    {
        // £787.39 GBP * 1.27 = $999.99 USD
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '787.39',
        ];

        $result = $this->rule->apply($item);
        $this->assertEquals($item, $result);
    }

    public function testShouldHandlePriceWithPoundSign(): void
    {
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '£787.41', // Will be converted to USD
        ];

        $this->expectException(\Exception::class);
        $this->rule->apply($item);
    }
}

