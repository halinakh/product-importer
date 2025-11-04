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
     * Create entity from CSV item data
     */
    private function mapToEntity(array $item): \App\Entity\TblProductData
    {
        $entity = new \App\Entity\TblProductData();
        $entity
            ->setName($item['Product Name'] ?? null)
            ->setDesc($item['Product Description'] ?? null)
            ->setCode($item['Product Code'] ?? null)
            ->setStock(is_numeric($item['Stock'] ?? null) ? (int)$item['Stock'] : 0)
            ->setCost(is_numeric(str_replace(['$', '£'], '', $item['Cost in GBP'] ?? '')) ? (float)str_replace(['$', '£'], '', $item['Cost in GBP']) : 0.0);
        
        if (!empty($item['discontinued_date'])) {
            $entity->setDiscontinued($item['discontinued_date']);
        }
        
        return $entity;
    }
}
