<?php

namespace App\Service;

/**
 * Currency converter service for converting GBP to USD
 * Used to apply business rules specified in USD to prices provided in GBP
 */
class CurrencyConverter
{
    // Default exchange rate: 1 GBP = 1.27 USD (approximate rate)
    // This can be configured via environment variable or parameter
    private float $gbpToUsdRate;

    public function __construct(float $gbpToUsdRate = 1.27)
    {
        $this->gbpToUsdRate = $gbpToUsdRate;
    }

    /**
     * Convert GBP amount to USD
     * 
     * @param float $gbpAmount Amount in GBP
     * @return float Amount in USD
     */
    public function gbpToUsd(float $gbpAmount): float
    {
        return $gbpAmount * $this->gbpToUsdRate;
    }

    /**
     * Parse price string and convert from GBP to USD
     * Handles currency symbols ($, £) and returns value in USD
     * 
     * @param string $priceString Price string (e.g., "50.12", "£50.12", "$50.12")
     * @return float Price in USD
     */
    public function parseAndConvertToUsd(string $priceString): float
    {
        // Remove currency symbols
        $cleanPrice = str_replace(['$', '£', ','], '', trim($priceString));
        
        if (!is_numeric($cleanPrice)) {
            return 0.0;
        }

        $gbpPrice = (float)$cleanPrice;
        
        return $this->gbpToUsd($gbpPrice);
    }
}


