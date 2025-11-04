<?php

namespace App\Tests\Service;

use App\Service\CSVReader;
use PHPUnit\Framework\TestCase;
use Symfony\Component\Filesystem\Filesystem;

class CSVReaderTest extends TestCase
{
    private CSVReader $reader;
    private string $testCsvPath;

    protected function setUp(): void
    {
        $this->reader = new CSVReader();
        $this->testCsvPath = sys_get_temp_dir() . '/test_products.csv';
        
        // Create test CSV file
        $csvContent = "Product Code,Product Name,Product Description,Stock,Cost in GBP,Discontinued\n";
        $csvContent .= "P0001,TV,32\" Tv,10,399.99,\n";
        $csvContent .= "P0002,Cd Player,Nice CD player,11,50.12,yes\n";
        file_put_contents($this->testCsvPath, $csvContent);
    }

    protected function tearDown(): void
    {
        if (file_exists($this->testCsvPath)) {
            unlink($this->testCsvPath);
        }
    }

    public function testShouldReadCsvRows(): void
    {
        $rows = iterator_to_array($this->reader->getRows($this->testCsvPath));
        
        $this->assertCount(2, $rows);
        $this->assertEquals('P0001', $rows[0]['Product Code']);
        $this->assertEquals('TV', $rows[0]['Product Name']);
        $this->assertEquals('10', $rows[0]['Stock']);
    }

    public function testShouldThrowExceptionForNonExistentFile(): void
    {
        $this->expectException(\InvalidArgumentException::class);
        
        iterator_to_array($this->reader->getRows('/non/existent/file.csv'));
    }
}
