<?php

namespace App\Service\Rule;

use App\Service\ImportRuleInterface;

class DiscontinuedRule implements ImportRuleInterface
{
    public function apply(array $item): array
    {
        // Check 'Discontinued' field from CSV
        $discontinued = $item['Discontinued'] ?? '';
        if (!empty($discontinued) && (strtolower($discontinued) === 'yes' || $discontinued === '1' || $discontinued === true)) {
            $item['discontinued_date'] = date('Y-m-d');
        }
        
        return $item;
    }
}

