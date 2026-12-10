<?php

require_once __DIR__ . '/src/Database.php';
require_once __DIR__ . '/src/UserRepository.php';
require_once __DIR__ . '/src/config.php';

header('Content-Type: application/json; charset=utf-8');
header('Access-Control-Allow-Origin: *');
header('Access-Control-Allow-Methods: GET, POST, OPTIONS');
header('Access-Control-Allow-Headers: Content-Type');

if ($_SERVER['REQUEST_METHOD'] === 'OPTIONS') {
    http_response_code(200);
    exit;
}

$repository = new UserRepository();
$method = $_SERVER['REQUEST_METHOD'];
$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);
$path = rtrim($path, '/');

try {
    if ($path === '/api/import' && $method === 'POST') {
        $config = require __DIR__ . '/src/config.php';
        $count = $repository->importFromCsv($config['csv']['path']);
        echo json_encode(['success' => true, 'imported' => $count]);
        
    } elseif ($path === '/api/users' && $method === 'GET') {
        $filters = [];
        
        if (isset($_GET['category']) && $_GET['category'] !== '') {
            $filters['category'] = $_GET['category'];
        }
        if (isset($_GET['gender']) && $_GET['gender'] !== '') {
            $filters['gender'] = $_GET['gender'];
        }
        if (isset($_GET['birth_date_from']) && $_GET['birth_date_from'] !== '') {
            $filters['birth_date_from'] = $_GET['birth_date_from'];
        }
        if (isset($_GET['birth_date_to']) && $_GET['birth_date_to'] !== '') {
            $filters['birth_date_to'] = $_GET['birth_date_to'];
        }
        if (isset($_GET['age']) && $_GET['age'] !== '') {
            $filters['age'] = (int)$_GET['age'];
        }
        if (isset($_GET['age_from']) && $_GET['age_from'] !== '') {
            $filters['age_from'] = (int)$_GET['age_from'];
        }
        if (isset($_GET['age_to']) && $_GET['age_to'] !== '') {
            $filters['age_to'] = (int)$_GET['age_to'];
        }

        $page = max(1, (int)($_GET['page'] ?? 1));
        $pageSize = min(100, max(1, (int)($_GET['page_size'] ?? 20)));

        $result = $repository->getAll($filters, $page, $pageSize);
        echo json_encode($result);
        
    } elseif ($path === '/api/users/export' && $method === 'GET') {
        $filters = [];
        
        if (isset($_GET['category']) && $_GET['category'] !== '') {
            $filters['category'] = $_GET['category'];
        }
        if (isset($_GET['gender']) && $_GET['gender'] !== '') {
            $filters['gender'] = $_GET['gender'];
        }
        if (isset($_GET['birth_date_from']) && $_GET['birth_date_from'] !== '') {
            $filters['birth_date_from'] = $_GET['birth_date_from'];
        }
        if (isset($_GET['birth_date_to']) && $_GET['birth_date_to'] !== '') {
            $filters['birth_date_to'] = $_GET['birth_date_to'];
        }
        if (isset($_GET['age']) && $_GET['age'] !== '') {
            $filters['age'] = (int)$_GET['age'];
        }
        if (isset($_GET['age_from']) && $_GET['age_from'] !== '') {
            $filters['age_from'] = (int)$_GET['age_from'];
        }
        if (isset($_GET['age_to']) && $_GET['age_to'] !== '') {
            $filters['age_to'] = (int)$_GET['age_to'];
        }

        $csv = $repository->exportCsv($filters);
        
        header('Content-Type: text/csv; charset=utf-8');
        header('Content-Disposition: attachment; filename="users_export_' . date('Y-m-d') . '.csv"');
        echo $csv;
        
    } elseif ($path === '/api/categories' && $method === 'GET') {
        $categories = $repository->getCategories();
        echo json_encode($categories);
        
    } elseif ($path === '/api/genders' && $method === 'GET') {
        $genders = $repository->getGenders();
        echo json_encode($genders);
        
    } elseif ($path === '/api/stats' && $method === 'GET') {
        $count = $repository->count();
        echo json_encode(['total_users' => $count]);
        
    } else {
        http_response_code(404);
        echo json_encode(['error' => 'Not found']);
    }
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}