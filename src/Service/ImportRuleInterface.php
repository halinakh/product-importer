<?php

namespace App\Service;

use Exception;

interface ImportRuleInterface
{
    /**
     * Apply rule to the item. Can mutate or validate.
     * Return modified item or throw exception to skip.
     *
     * @param array $item
     * @return array
     * @throws Exception if item should be skipped
     */
    public function apply(array $item): array;
}
