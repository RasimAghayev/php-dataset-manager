<?php

require_once __DIR__ . '/Database.php';
require_once __DIR__ . '/CsvParser.php';
require_once __DIR__ . '/config.php';

class UserRepository {
    private PDO $db;
    private array $appConfig;

    public function __construct() {
        $config = require __DIR__ . '/config.php';
        $this->db = Database::getInstance($config);
        $this->appConfig = $config['app'];
    }

    public function importFromCsv(string $csvPath): int {
        $parser = new CsvParser($csvPath);
        $count = 0;
        
        $stmt = $this->db->prepare("
            INSERT OR IGNORE INTO users (category, firstname, lastname, email, gender, birth_date)
            VALUES (:category, :firstname, :lastname, :email, :gender, :birth_date)
        ");

        $this->db->beginTransaction();
        try {
            foreach ($parser->parse() as $row) {
                $stmt->execute([
                    ':category' => $row['category'] ?? '',
                    ':firstname' => $row['firstname'] ?? '',
                    ':lastname' => $row['lastname'] ?? '',
                    ':email' => $row['email'] ?? '',
                    ':gender' => $row['gender'] ?? '',
                    ':birth_date' => $row['birthDate'] ?? '',
                ]);
                $count++;
            }
            $this->db->commit();
        } catch (Exception $e) {
            $this->db->rollBack();
            throw $e;
        }

        return $count;
    }

    public function getAll(array $filters = [], int $page = 1, int $pageSize = 20): array {
        $where = $this->buildWhereClause($filters);
        $params = $this->buildParams($filters);
        
        $offset = ($page - 1) * $pageSize;
        $params[':limit'] = $pageSize;
        $params[':offset'] = $offset;

        $sql = "SELECT * FROM users {$where} ORDER BY id LIMIT :limit OFFSET :offset";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $data = $stmt->fetchAll();

        $countSql = "SELECT COUNT(*) as total FROM users {$where}";
        $countStmt = $this->db->prepare($countSql);
        unset($params[':limit'], $params[':offset']);
        $countStmt->execute($params);
        $total = $countStmt->fetch()['total'] ?? 0;

        return [
            'data' => $data,
            'pagination' => [
                'page' => $page,
                'page_size' => $pageSize,
                'total' => (int)$total,
                'total_pages' => (int)ceil($total / $pageSize),
            ],
        ];
    }

    public function exportCsv(array $filters = []): string {
        $where = $this->buildWhereClause($filters);
        $params = $this->buildParams($filters);

        $sql = "SELECT * FROM users {$where} ORDER BY id";
        $stmt = $this->db->prepare($sql);
        $stmt->execute($params);
        $rows = $stmt->fetchAll();

        $output = fopen('php://memory', 'w');
        fputcsv($output, ['category', 'firstname', 'lastname', 'email', 'gender', 'birthDate']);
        
        foreach ($rows as $row) {
            fputcsv($output, [
                $row['category'],
                $row['firstname'],
                $row['lastname'],
                $row['email'],
                $row['gender'],
                $row['birth_date'],
            ]);
        }

        rewind($output);
        $csv = stream_get_contents($output);
        fclose($output);

        return $csv;
    }

    public function getCategories(): array {
        $stmt = $this->db->query("SELECT DISTINCT category FROM users ORDER BY category");
        return array_column($stmt->fetchAll(), 'category');
    }

    public function getGenders(): array {
        $stmt = $this->db->query("SELECT DISTINCT gender FROM users ORDER BY gender");
        return array_column($stmt->fetchAll(), 'gender');
    }

    public function count(): int {
        $stmt = $this->db->query("SELECT COUNT(*) as total FROM users");
        return (int)($stmt->fetch()['total'] ?? 0);
    }

    private function buildWhereClause(array $filters): string {
        $conditions = [];

        if (!empty($filters['category'])) {
            $conditions[] = "category = :category";
        }
        if (!empty($filters['gender'])) {
            $conditions[] = "gender = :gender";
        }
        if (!empty($filters['birth_date_from'])) {
            $conditions[] = "birth_date >= :birth_date_from";
        }
        if (!empty($filters['birth_date_to'])) {
            $conditions[] = "birth_date <= :birth_date_to";
        }
        if (!empty($filters['age'])) {
            $conditions[] = $this->buildAgeCondition((int)$filters['age']);
        }
        if (!empty($filters['age_from']) || !empty($filters['age_to'])) {
            $ageConditions = [];
            if (!empty($filters['age_from'])) {
                $ageConditions[] = $this->buildAgeCondition((int)$filters['age_from'], '>=');
            }
            if (!empty($filters['age_to'])) {
                $ageConditions[] = $this->buildAgeCondition((int)$filters['age_to'], '<=');
            }
            if (!empty($ageConditions)) {
                $conditions[] = '(' . implode(' AND ', $ageConditions) . ')';
            }
        }

        return $conditions ? 'WHERE ' . implode(' AND ', $conditions) : '';
    }

    private function buildAgeCondition(int $age, string $operator = '='): string {
        $date = new DateTime();
        $date->modify("-{$age} years");
        $birthDate = $date->format('Y-m-d');
        
        if ($operator === '=') {
            $start = $date->format('Y-m-d');
            $date->modify('+1 day');
            $end = $date->format('Y-m-d');
            return "birth_date >= '{$start}' AND birth_date < '{$end}'";
        }
        
        return "birth_date {$operator} '{$birthDate}'";
    }

    private function buildParams(array $filters): array {
        $params = [];
        
        if (!empty($filters['category'])) {
            $params[':category'] = $filters['category'];
        }
        if (!empty($filters['gender'])) {
            $params[':gender'] = $filters['gender'];
        }
        if (!empty($filters['birth_date_from'])) {
            $params[':birth_date_from'] = $filters['birth_date_from'];
        }
        if (!empty($filters['birth_date_to'])) {
            $params[':birth_date_to'] = $filters['birth_date_to'];
        }
        
        return $params;
    }
}