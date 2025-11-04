<?php

namespace App\Tests\Service;

use App\Service\CurrencyConverter;
use PHPUnit\Framework\TestCase;

class CurrencyConverterTest extends TestCase
{
    public function testShouldConvertGbpToUsd(): void
    {
        $converter = new CurrencyConverter(1.27);
        
        $this->assertEqualsWithDelta(5.00, $converter->gbpToUsd(3.94), 0.01);
        $this->assertEqualsWithDelta(1000.00, $converter->gbpToUsd(787.40), 0.01);
    }

    public function testShouldParseAndConvertPriceString(): void
    {
        $converter = new CurrencyConverter(1.27);
        
        $this->assertEqualsWithDelta(5.00, $converter->parseAndConvertToUsd('3.94'), 0.01);
        $this->assertEqualsWithDelta(5.00, $converter->parseAndConvertToUsd('£3.94'), 0.01);
        $this->assertEqualsWithDelta(5.00, $converter->parseAndConvertToUsd('$3.94'), 0.01);
    }

    public function testShouldHandleInvalidPriceString(): void
    {
        $converter = new CurrencyConverter(1.27);
        
        $this->assertEquals(0.0, $converter->parseAndConvertToUsd('invalid'));
        $this->assertEquals(0.0, $converter->parseAndConvertToUsd(''));
    }

    public function testShouldUseCustomExchangeRate(): void
    {
        $converter = new CurrencyConverter(1.30); // Different rate
        
        $this->assertEqualsWithDelta(5.00, $converter->gbpToUsd(3.846), 0.01);
    }
}

