<?php

namespace App\Service\Rule;

use App\Service\ImportRuleInterface;
use App\Service\CurrencyConverter;

/**
 * Rule: Skip items with price < $5 USD AND stock < 10
 * 
 * Converts GBP prices from CSV to USD for comparison against $5 limit
 */
class PriceAndStockRule implements ImportRuleInterface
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
        $stock = is_numeric($item['Stock'] ?? null) ? (int)$item['Stock'] : 0;
        
        // Rule: Skip if price < $5 USD AND stock < 10
        if ($priceUsd < 5 && $stock < 10) {
            throw new \Exception('Price < $5 USD and stock < 10: skipping item.');
        }

        return $item;
    }
}

