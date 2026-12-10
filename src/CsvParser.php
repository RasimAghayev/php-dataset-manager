<?php

require_once __DIR__ . '/config.php';

class CsvParser {
    private string $filePath;
    private string $delimiter;
    private array $headers = [];

    public function __construct(string $filePath, string $delimiter = ',') {
        $this->filePath = $filePath;
        $this->delimiter = $delimiter;
    }

    public function parse(): Generator {
        if (!file_exists($this->filePath)) {
            throw new RuntimeException("CSV file not found: {$this->filePath}");
        }

        $handle = fopen($this->filePath, 'r');
        if ($handle === false) {
            throw new RuntimeException("Unable to open CSV file: {$this->filePath}");
        }

        try {
            $firstLine = fgets($handle);
            if ($firstLine === false) {
                return;
            }
            $this->headers = $this->parseLine($firstLine);

            while (($line = fgets($handle)) !== false) {
                $line = trim($line);
                if ($line === '') {
                    continue;
                }
                $fields = $this->parseLine($line);
                if (count($fields) === count($this->headers)) {
                    yield array_combine($this->headers, $fields);
                }
            }
        } finally {
            fclose($handle);
        }
    }

    private function parseLine(string $line): array {
        $fields = [];
        $field = '';
        $inQuotes = false;
        $len = strlen($line);

        for ($i = 0; $i < $len; $i++) {
            $char = $line[$i];
            
            if ($char === '"') {
                if ($inQuotes && $i + 1 < $len && $line[$i + 1] === '"') {
                    $field .= '"';
                    $i++;
                } else {
                    $inQuotes = !$inQuotes;
                }
            } elseif ($char === $this->delimiter && !$inQuotes) {
                $fields[] = $field;
                $field = '';
            } else {
                $field .= $char;
            }
        }
        $fields[] = $field;

        return array_map('trim', $fields);
    }

    public function getHeaders(): array {
        return $this->headers;
    }
}