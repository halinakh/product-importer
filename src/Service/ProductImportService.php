<?php

namespace App\Service;

use Doctrine\ORM\EntityManagerInterface;
use Doctrine\Persistence\ManagerRegistry;
use App\Service\CSVReader;
use App\Service\ImportRuleInterface;

class ProductImportService
{
    private ManagerRegistry $registry;
    private CSVReader $csvReader;
    private array $rules;
    private bool $testMode;

    public function __construct(ManagerRegistry $registry, CSVReader $csvReader, array $rules = [], bool $testMode = false)
    {
        $this->registry = $registry;
        $this->csvReader = $csvReader;
        $this->rules = $rules;
        $this->testMode = $testMode;
    }

    private function getEntityManager(): EntityManagerInterface
    {
        return $this->registry->getManager();
    }

    /**
     * @param string $csvPath
     * @return array
     */
    public function import(string $csvPath): array
    {
        $processed = 0;
        $imported = 0;
        $skipped = [];
        $seenCodes = []; // Track Product Codes seen in this import session

        foreach ($this->csvReader->getRows($csvPath) as $item) {
            $processed++;
            $productCode = $item['Product Code'] ?? null;
            
            // Check for duplicate Product Code in this CSV import
            if ($productCode && isset($seenCodes[$productCode])) {
                $skipped[] = [
                    'item' => $item,
                    'reason' => "Duplicate Product Code '{$productCode}' found in CSV file",
                ];
                continue;
            }
            
            if ($productCode) {
                $seenCodes[$productCode] = true;
            }
            
            try {
                foreach ($this->rules as $rule) {
                    $item = $rule->apply($item);
                }
                if (!$this->testMode) {
                    $em = $this->getEntityManager();
                    // Use transaction per item to handle errors
                    $em->beginTransaction();
                    try {
                        // Check if Product Code already exists in database
                        if ($productCode) {
                            $repository = $em->getRepository(\App\Entity\TblProductData::class);
                            $existing = $repository->findOneBy(['code' => $productCode]);
                            if ($existing) {
                                throw new \Exception("Product Code '{$productCode}' already exists in database");
                            }
                        }
                        
                        $product = $this->mapToEntity($item);
                        $em->persist($product);
                        $em->flush();
                        $em->commit();
                    } catch (\Throwable $e) {
                        if ($em->isOpen()) {
                            $em->rollback();
                        }
                        // Reset EntityManager if it was closed
                        if (!$em->isOpen()) {
                            $this->registry->resetManager();
                        }
                        throw $e; // Re-throw to be caught by outer catch
                    }
                    $em->clear(); // Clear after each item to prevent memory issues
                }
                $imported++;
            } catch (\Throwable $e) {
                // Reset EntityManager if it was closed
                if (!$this->testMode) {
                    $em = $this->getEntityManager();
                    if (!$em->isOpen()) {
                        $this->registry->resetManager();
                    } else {
                        $em->clear();
                    }
                }
                
                $skipped[] = [
                    'item' => $item,
                    'reason' => $e->getMessage(),
                ];
            }
        }
        
        return [
            'processed' => $processed,
            'imported' => $imported,
            'skipped' => $skipped,
            'success' => ($processed === ($imported + count($skipped))),
        ];
    }

    /**
     * Create entity from CSV item data with validation
     * Validates data format and database constraints before entity creation
     */
    private function mapToEntity(array $item): \App\Entity\TblProductData
    {
        // Validate required fields
        $productCode = trim($item['Product Code'] ?? '');
        $productName = trim($item['Product Name'] ?? '');
        $productDesc = trim($item['Product Description'] ?? '');
        
        // Validate Product Code (required, max 10 chars per database schema)
        if (empty($productCode)) {
            throw new \InvalidArgumentException('Product Code is required and cannot be empty');
        }
        if (strlen($productCode) > 10) {
            throw new \InvalidArgumentException("Product Code '{$productCode}' exceeds maximum length of 10 characters");
        }
        
        // Validate Product Name (required, max 50 chars per database schema)
        if (empty($productName)) {
            throw new \InvalidArgumentException("Product Name is required for Product Code '{$productCode}'");
        }
        if (strlen($productName) > 50) {
            throw new \InvalidArgumentException("Product Name for '{$productCode}' exceeds maximum length of 50 characters");
        }
        
        // Validate Product Description (required, max 255 chars per database schema)
        if (empty($productDesc)) {
            throw new \InvalidArgumentException("Product Description is required for Product Code '{$productCode}'");
        }
        if (strlen($productDesc) > 255) {
            throw new \InvalidArgumentException("Product Description for '{$productCode}' exceeds maximum length of 255 characters");
        }
        
        // Validate and parse Stock (must be numeric, non-negative)
        $stockValue = trim($item['Stock'] ?? '');
        $stock = 0;
        if (!empty($stockValue)) {
            if (!is_numeric($stockValue)) {
                throw new \InvalidArgumentException("Stock value '{$stockValue}' for Product Code '{$productCode}' is not numeric");
            }
            $stock = (int)$stockValue;
            if ($stock < 0) {
                throw new \InvalidArgumentException("Stock value '{$stock}' for Product Code '{$productCode}' cannot be negative");
            }
        }
        
        // Validate and parse Cost (must be numeric, non-negative)
        $costField = trim($item['Cost in GBP'] ?? '');
        $cost = 0.0;
        if (!empty($costField)) {
            $cleanCost = str_replace(['$', '£', ',', ' '], '', $costField);
            if (!is_numeric($cleanCost)) {
                throw new \InvalidArgumentException("Cost '{$costField}' for Product Code '{$productCode}' is not numeric");
            }
            $cost = (float)$cleanCost;
            if ($cost < 0) {
                throw new \InvalidArgumentException("Cost '{$cost}' for Product Code '{$productCode}' cannot be negative");
            }
        }
        
        $entity = new \App\Entity\TblProductData();
        $entity
            ->setName($productName)
            ->setDesc($productDesc)
            ->setCode($productCode)
            ->setStock($stock)
            ->setCost($cost);
        
        if (!empty($item['discontinued_date'])) {
            $entity->setDiscontinued($item['discontinued_date']);
        }
        
        return $entity;
    }
}
