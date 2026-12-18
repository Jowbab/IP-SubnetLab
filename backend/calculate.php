<?php
header('Content-Type: application/json; charset=utf-8');

function sendResponse($status, $data)
{
    http_response_code($status);
    echo json_encode($data);
    exit();
}

function ipToNumber($ip)
{
    $parts = explode('.', $ip);
    $value = 0;

    for ($i = 0; $i < 4; $i++) {
        $value = ($value * 256) + (int) $parts[$i];
    }

    return $value;
}

function numberToIp($value)
{
    $first = floor($value / 16777216) % 256;
    $second = floor($value / 65536) % 256;
    $third = floor($value / 256) % 256;
    $fourth = $value % 256;

    return $first . '.' . $second . '.' . $third . '.' . $fourth;
}

function ipToBinary($ip)
{
    $parts = explode('.', $ip);
    $binaryParts = [];

    for ($i = 0; $i < 4; $i++) {
        $binary = decbin((int) $parts[$i]);
        $binaryParts[] = str_pad($binary, 8, '0', STR_PAD_LEFT);
    }

    return implode('.', $binaryParts);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    sendResponse(405, [
        'success' => false,
        'message' => 'Use POST to calculate a subnet.'
    ]);
}

$raw = json_decode(file_get_contents('php://input'), true);
if (!is_array($raw)) {
    sendResponse(400, [
        'success' => false,
        'message' => 'Invalid request body.'
    ]);
}

$ip = trim((string)($raw['ip'] ?? ''));
$prefixRaw = $raw['cidr'] ?? null;

if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
    sendResponse(422, [
        'success' => false,
        'message' => 'Enter a valid IPv4 address, such as 192.168.1.10.'
    ]);
}

if (filter_var($prefixRaw, FILTER_VALIDATE_INT) === false) {
    sendResponse(422, [
        'success' => false,
        'message' => 'CIDR prefix must be a whole number from 0 to 32.'
    ]);
}

$prefix = (int)$prefixRaw;
if ($prefix < 0 || $prefix > 32) {
    sendResponse(422, [
        'success' => false,
        'message' => 'CIDR prefix must be between 0 and 32.'
    ]);
}

$ipInt = ipToNumber($ip);
$maskInt = 0;
if ($prefix > 0) {
    $maskInt = (4294967295 << (32 - $prefix)) & 4294967295;
}

$wildcardInt = (~$maskInt) & 0xFFFFFFFF;
$blockSize = 256;
$maskIp = numberToIp($maskInt);
$maskParts = explode('.', $maskIp);

if ($prefix === 32) {
    $blockSize = 1;
} else {
    for ($i = 0; $i < 4; $i++) {
        $maskOctet = (int) $maskParts[$i];
        if ($maskOctet < 255) {
            $blockSize = 256 - $maskOctet;
            break;
        }
    }
}

$networkInt = $ipInt & $maskInt;
$broadcastInt = $networkInt | $wildcardInt;
$network = numberToIp($networkInt);

$total = 2 ** (32 - $prefix);

if ($prefix === 31) {
    $usable = 2;
    $firstHost = numberToIp($networkInt);
    $lastHost = numberToIp($broadcastInt);
    $hostRange = $firstHost . ' – ' . $lastHost . ' (point-to-point)';
} elseif ($prefix === 32) {
    $usable = 1;
    $firstHost = numberToIp($networkInt);
    $lastHost = numberToIp($networkInt);
    $hostRange = $firstHost . ' (single address)';
} else {
    $usable = $total - 2;
    $firstHost = numberToIp($networkInt + 1);
    $lastHost = numberToIp($broadcastInt - 1);
    $hostRange = $firstHost . ' – ' . $lastHost;
}

$result = [
    'success' => true,
    'ip' => $ip,
    'cidr' => $prefix,
    'network' => $network,
    'networkCidr' => $network . '/' . $prefix,
    'subnetMask' => numberToIp($maskInt),
    'blockSize' => number_format($blockSize, 0, '.', ','),
    'broadcast' => numberToIp($broadcastInt),
    'totalAddresses' => number_format($total, 0, '.', ','),
    'usableHosts' => number_format($usable, 0, '.', ','),
    'hostRange' => $hostRange,
    'firstHost' => $firstHost,
    'lastHost' => $lastHost,
    'binaryIp' => ipToBinary($ip),
    'binaryMask' => ipToBinary(numberToIp($maskInt)),
    'note' => $prefix === 31
        ? 'A /31 is commonly used for point-to-point links; both addresses are usable endpoints.'
        : ($prefix === 32 ? 'A /32 represents one individual IPv4 address.' : '')
];

sendResponse(200, $result);
