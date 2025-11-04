<?php

namespace App\Service;

/**
 * CSV Reader with robust error handling for:
 * - Encoding issues (UTF-8 conversion)
 * - Line termination problems (Windows/Unix/Mac)
 * - Malformed CSV rows
 * - Invalid data formatting
 */
class CSVReader
{
    /**
     * Generator: yields each row as assoc array
     * Handles encoding, line termination, and malformed rows
     * 
     * @param string $path Path to CSV file
     * @return \Generator
     * @throws \InvalidArgumentException If file is not readable
     * @throws \RuntimeException If file cannot be opened
     */
    public function getRows(string $path): \Generator
    {
        if (!is_readable($path)) {
            throw new \InvalidArgumentException("File not readable: $path");
        }

        // Try to detect encoding and convert to UTF-8
        $content = file_get_contents($path);
        $encoding = mb_detect_encoding($content, ['UTF-8', 'ISO-8859-1', 'Windows-1252'], true);
        
        if ($encoding && $encoding !== 'UTF-8') {
            $content = mb_convert_encoding($content, 'UTF-8', $encoding);
            // Write converted content to temp file
            $tempFile = tempnam(sys_get_temp_dir(), 'csv_');
            file_put_contents($tempFile, $content);
            $path = $tempFile;
        }

        // Open with auto-detection of line endings
        $handle = fopen($path, 'r');
        if (!$handle) {
            throw new \RuntimeException("Unable to open file: $path");
        }

        // Normalize line endings and detect delimiter
        $firstLine = fgets($handle);
        rewind($handle);
        
        // Detect delimiter (comma, semicolon, tab)
        $delimiter = $this->detectDelimiter($firstLine);
        
        $headers = null;
        $lineNumber = 0;
        
        while (($row = fgetcsv($handle, 0, $delimiter)) !== false) {
            $lineNumber++;
            
            // Skip empty rows
            if (empty(array_filter($row))) {
                continue;
            }
            
            // Normalize row data (trim whitespace, handle encoding)
            $row = array_map(function($field) {
                return trim($field ?? '');
            }, $row);
            
            if (!$headers) {
                // Validate headers
                $headers = $this->normalizeHeaders($row);
                if (empty($headers)) {
                    throw new \RuntimeException("CSV file has invalid or empty headers");
                }
                continue;
            }
            
            // Skip rows with mismatched column count (potential manual interference)
            if (count($row) !== count($headers)) {
                continue;
            }
            
            $item = array_combine($headers, $row);
            
            // Skip rows where all fields are empty (after normalization)
            if (empty(array_filter($item, function($value) {
                return !empty(trim($value));
            }))) {
                continue;
            }
            
            yield $item;
        }
        
        fclose($handle);
        
        // Clean up temp file if created
        if (isset($tempFile) && file_exists($tempFile)) {
            unlink($tempFile);
        }
    }

    /**
     * Detect CSV delimiter
     */
    private function detectDelimiter(string $line): string
    {
        $delimiters = [',', ';', "\t"];
        $counts = [];
        
        foreach ($delimiters as $delimiter) {
            $counts[$delimiter] = substr_count($line, $delimiter);
        }
        
        return array_search(max($counts), $counts) ?: ',';
    }

    /**
     * Normalize and validate headers
     */
    private function normalizeHeaders(array $row): array
    {
        $headers = [];
        foreach ($row as $header) {
            $normalized = trim($header ?? '');
            // Remove BOM if present (common encoding issue)
            $normalized = preg_replace('/^\xEF\xBB\xBF/', '', $normalized);
            $headers[] = $normalized;
        }
        
        return $headers;
    }
}
