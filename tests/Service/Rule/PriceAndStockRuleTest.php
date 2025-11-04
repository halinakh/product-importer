<?php

namespace App\Tests\Service\Rule;

use App\Service\CurrencyConverter;
use App\Service\Rule\PriceAndStockRule;
use PHPUnit\Framework\TestCase;

class PriceAndStockRuleTest extends TestCase
{
    private PriceAndStockRule $rule;
    private CurrencyConverter $converter;

    protected function setUp(): void
    {
        // Use 1.27 as exchange rate (1 GBP = 1.27 USD)
        $this->converter = new CurrencyConverter(1.27);
        $this->rule = new PriceAndStockRule($this->converter);
    }

    public function testShouldSkipWhenPriceLessThan5UsdAndStockLessThan10(): void
    {
        // £3.94 GBP = ~$5 USD (at 1.27 rate), so £3.93 should be < $5 USD
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '3.93', // £3.93 * 1.27 = $4.99 USD < $5
            'Stock' => '9',
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Price < $5 USD and stock < 10: skipping item.');

        $this->rule->apply($item);
    }

    public function testShouldPassWhenPriceLessThan5UsdButStockGreaterOrEqual10(): void
    {
        // £3.93 GBP = ~$4.99 USD < $5, but stock is 10, so should pass
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '3.93',
            'Stock' => '10',
        ];

        $result = $this->rule->apply($item);
        $this->assertEquals($item, $result);
    }

    public function testShouldPassWhenPriceGreaterOrEqual5UsdAndStockLessThan10(): void
    {
        // £3.94 GBP * 1.27 = $5.00 USD, so should pass
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '3.94', // £3.94 * 1.27 = $5.00 USD
            'Stock' => '9',
        ];

        $result = $this->rule->apply($item);
        $this->assertEquals($item, $result);
    }

    public function testShouldHandlePriceWithPoundSign(): void
    {
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '£3.93', // Will be converted to USD
            'Stock' => '9',
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Price < $5 USD and stock < 10: skipping item.');

        $this->rule->apply($item);
    }

    public function testShouldHandleEmptyStock(): void
    {
        // Empty stock becomes 0, which is < 10, so item should be skipped if price < $5 USD
        // £3.93 * 1.27 = $4.99 USD < $5, and stock 0 < 10, so should skip
        $item = [
            'Product Code' => 'P0001',
            'Cost in GBP' => '3.93',
            'Stock' => '',
        ];

        $this->expectException(\Exception::class);
        $this->expectExceptionMessage('Price < $5 USD and stock < 10: skipping item.');
        $this->rule->apply($item);
    }
}

