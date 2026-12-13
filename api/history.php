<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

$file = __DIR__ . '/../data/history.json';
if (!is_file($file)) {
    file_put_contents($file, "[]", LOCK_EX);
}
$history = json_decode((string)file_get_contents($file), true);
if (!is_array($history)) $history = [];

function output(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'GET') {
    output(200, ['success' => true, 'history' => array_slice($history, 0, 20)]);
}

if ($method === 'POST') {
    $input = json_decode(file_get_contents('php://input'), true);
    if (!is_array($input) || !isset($input['ip'], $input['cidr'], $input['network'], $input['subnetMask'])) {
        output(400, ['success' => false, 'message' => 'Incomplete history record.']);
    }

    $record = [
        'ip' => (string)$input['ip'],
        'cidr' => (int)$input['cidr'],
        'network' => (string)$input['network'],
        'subnetMask' => (string)$input['subnetMask'],
        'createdAt' => date('Y-m-d H:i:s')
    ];
    array_unshift($history, $record);
    $history = array_slice($history, 0, 20);

    $json = json_encode($history, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($json === false || file_put_contents($file, $json, LOCK_EX) === false) {
        output(500, ['success' => false, 'message' => 'Could not save history. Check folder permissions.']);
    }
    output(200, ['success' => true, 'message' => 'Calculation saved.']);
}

if ($method === 'DELETE') {
    if (file_put_contents($file, "[]", LOCK_EX) === false) {
        output(500, ['success' => false, 'message' => 'Could not clear history.']);
    }
    output(200, ['success' => true, 'message' => 'History cleared.']);
}

header('Allow: GET, POST, DELETE');
output(405, ['success' => false, 'message' => 'Method not allowed.']);
