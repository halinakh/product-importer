<?php

namespace App\Service\Rule;

use App\Service\ImportRuleInterface;
use App\Service\CurrencyConverter;

/**
 * Rule: Skip items with price > $1000 USD
 * 
 * Converts GBP prices from CSV to USD for comparison against $1000 limit
 */
class MaxPriceRule implements ImportRuleInterface
{
    private CurrencyConverter $converter;

    public function __construct(CurrencyConverter $converter)
    {
        $this->converter = $converter;
    }

    public function apply(array $item): array
    {
        $costField = $item['Cost in GBP'] ?? '';
        // Convert GBP to USD for rule comparison
        $priceUsd = $this->converter->parseAndConvertToUsd($costField);
        
        // Rule: Skip if price > $1000 USD
        if ($priceUsd > 1000) {
            throw new \Exception('Price over $1000 USD: skipping item.');
        }
        
        return $item;
    }
}

