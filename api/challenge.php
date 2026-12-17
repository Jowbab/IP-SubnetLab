<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');
header('Cache-Control: no-store');

function challengeRespond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    header('Allow: GET');
    challengeRespond(405, ['success' => false, 'message' => 'Use GET to generate a subnetting challenge.']);
}

function challengeIpIntToIp(int $value): string {
    return implode('.', [
        ($value >> 24) & 255,
        ($value >> 16) & 255,
        ($value >> 8) & 255,
        $value & 255
    ]);
}

$prefix = random_int(8, 30);
$firstOctet = random_int(1, 223);
if ($firstOctet === 127) {
    $firstOctet = 128;
}
$secondOctet = random_int(0, 255);
$thirdOctet = random_int(0, 255);
$fourthOctet = random_int(1, 254);
$ip = implode('.', [$firstOctet, $secondOctet, $thirdOctet, $fourthOctet]);
$ipInt = ($firstOctet << 24) | ($secondOctet << 16) | ($thirdOctet << 8) | $fourthOctet;
$maskInt = $prefix === 0 ? 0 : ((0xFFFFFFFF << (32 - $prefix)) & 0xFFFFFFFF);
$wildcardInt = (~$maskInt) & 0xFFFFFFFF;
$networkInt = $ipInt & $maskInt;
$broadcastInt = $networkInt | $wildcardInt;
$totalAddresses = 2 ** (32 - $prefix);

if ($prefix <= 30) {
    $usableHosts = $totalAddresses - 2;
} elseif ($prefix === 31) {
    $usableHosts = 2;
} else {
    $usableHosts = 1;
}

$difficulty = $prefix < 17 ? 'Easy' : ($prefix < 25 ? 'Intermediate' : 'Advanced');

challengeRespond(200, [
    'success' => true,
    'ip' => $ip,
    'cidr' => $prefix,
    'network' => challengeIpIntToIp($networkInt),
    'broadcast' => challengeIpIntToIp($broadcastInt),
    'subnetMask' => challengeIpIntToIp($maskInt),
    'usableHosts' => number_format($usableHosts, 0, '.', ','),
    'difficulty' => $difficulty
]);
