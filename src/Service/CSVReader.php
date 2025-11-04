<?php

namespace App\Service;

class CSVReader
{
    /**
     * Generator: yields each row as assoc array (or skips empty lines)
     */
    public function getRows(string $path): \Generator
    {
        if (!is_readable($path)) {
            throw new \InvalidArgumentException("File not readable: $path");
        }
        $handle = fopen($path, 'r');
        if (!$handle) {
            throw new \RuntimeException("Unable to open file: $path");
        }
        $headers = null;
        while (($row = fgetcsv($handle)) !== false) {
            if (!$headers) {
                $headers = $row;
                continue;
            }
            if (count($row) !== count($headers)) {
                continue; // Skip malformed
            }
            yield array_combine($headers, $row);
        }
        fclose($handle);
    }
}
