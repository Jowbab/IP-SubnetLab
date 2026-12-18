<?php
declare(strict_types=1);

header('Content-Type: application/json; charset=utf-8');

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    http_response_code(405);
    echo json_encode(['success' => false, 'message' => 'Use POST to save a CSV copy.']);
    exit;
}

$input = json_decode((string)file_get_contents('php://input'), true);
if (!is_array($input) || !isset($input['ip'], $input['cidr'])) {
    http_response_code(400);
    echo json_encode(['success' => false, 'message' => 'Incomplete CSV data.']);
    exit;
}

$directory = __DIR__ . '/../data';
if (!is_dir($directory) && !mkdir($directory, 0777, true)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not access the data folder.']);
    exit;
}

$file = $directory . '/subnet-results.csv';
$handle = fopen($file, 'wb');
if ($handle === false) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not create the CSV file.']);
    exit;
}

fwrite($handle, "\xEF\xBB\xBF");

$rows = [
    ['Field', 'Value'],
    ['IP address', (string)$input['ip']],
    ['CIDR prefix', '/' . (string)$input['cidr']],
    ['Network address', (string)($input['network'] ?? '')],
    ['Network CIDR', (string)($input['networkCidr'] ?? '')],
    ['Subnet mask', (string)($input['subnetMask'] ?? '')],
    ['Block size', (string)($input['blockSize'] ?? '')],
    ['Broadcast address', (string)($input['broadcast'] ?? '')],
    ['Total addresses', (string)($input['totalAddresses'] ?? '')],
    ['Usable hosts', (string)($input['usableHosts'] ?? '')],
    ['Host range', (string)($input['hostRange'] ?? '')],
    ['Binary IP', (string)($input['binaryIp'] ?? '')],
    ['Binary mask', (string)($input['binaryMask'] ?? '')]
];

if (!empty($input['note'])) {
    $rows[] = ['Note', (string)$input['note']];
}

foreach ($rows as $row) {
    fputcsv($handle, $row);
}

if (!fclose($handle)) {
    http_response_code(500);
    echo json_encode(['success' => false, 'message' => 'Could not finish saving the CSV file.']);
    exit;
}

echo json_encode([
    'success' => true,
    'file' => 'data/subnet-results.csv'
], JSON_UNESCAPED_SLASHES);
