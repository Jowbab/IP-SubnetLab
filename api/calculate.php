<?php
declare(strict_types=1);
header('Content-Type: application/json; charset=utf-8');

function respond(int $status, array $data): never {
    http_response_code($status);
    echo json_encode($data, JSON_UNESCAPED_SLASHES);
    exit;
}

function ipToUnsignedInt(string $ip): int {
    $parts = explode('.', $ip);
    $value = 0;
    foreach ($parts as $part) {
        $value = ($value * 256) + (int)$part;
    }
    return $value;
}

function unsignedIntToIp(int $value): string {
    return implode('.', [
        ($value >> 24) & 255,
        ($value >> 16) & 255,
        ($value >> 8) & 255,
        $value & 255
    ]);
}

function binaryIp(string $ip): string {
    return implode('.', array_map(
        static fn(string $part): string => str_pad(decbin((int)$part), 8, '0', STR_PAD_LEFT),
        explode('.', $ip)
    ));
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    respond(405, ['success' => false, 'message' => 'Use POST to calculate a subnet.']);
}

$raw = json_decode(file_get_contents('php://input'), true);
if (!is_array($raw)) {
    respond(400, ['success' => false, 'message' => 'Invalid request body.']);
}

$ip = trim((string)($raw['ip'] ?? ''));
$prefixRaw = $raw['cidr'] ?? null;

if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_IPV4) === false) {
    respond(422, ['success' => false, 'message' => 'Enter a valid IPv4 address, such as 192.168.1.10.']);
}
if (filter_var($prefixRaw, FILTER_VALIDATE_INT) === false) {
    respond(422, ['success' => false, 'message' => 'CIDR prefix must be a whole number from 0 to 32.']);
}
$prefix = (int)$prefixRaw;
if ($prefix < 0 || $prefix > 32) {
    respond(422, ['success' => false, 'message' => 'CIDR prefix must be between 0 and 32.']);
}

$firstOctet = (int)explode('.', $ip)[0];
$addressClass = null;
$minimumPrefix = null;
if ($firstOctet >= 1 && $firstOctet <= 126) {
    $addressClass = 'Class A';
    $minimumPrefix = 8;
} elseif ($firstOctet >= 128 && $firstOctet <= 191) {
    $addressClass = 'Class B';
    $minimumPrefix = 16;
} elseif ($firstOctet >= 192 && $firstOctet <= 223) {
    $addressClass = 'Class C';
    $minimumPrefix = 24;
}
if ($minimumPrefix !== null && $prefix < $minimumPrefix) {
    respond(422, [
        'success' => false,
        'message' => "Invalid CIDR prefix for $addressClass addresses. Use /$minimumPrefix or longer."
    ]);
}

$ipInt = ipToUnsignedInt($ip);
$maskInt = $prefix === 0 ? 0 : ((0xFFFFFFFF << (32 - $prefix)) & 0xFFFFFFFF);
$wildcardInt = (~$maskInt) & 0xFFFFFFFF;
$blockSize = 1;
foreach (explode('.', unsignedIntToIp($maskInt)) as $maskOctet) {
    if ((int)$maskOctet < 255) {
        $blockSize = 256 - (int)$maskOctet;
        break;
    }
}
$networkInt = $ipInt & $maskInt;
$broadcastInt = $networkInt | $wildcardInt;

$total = 2 ** (32 - $prefix);
if ($prefix <= 30) {
    $usable = $total - 2;
    $firstHost = unsignedIntToIp($networkInt + 1);
    $lastHost = unsignedIntToIp($broadcastInt - 1);
    $hostRange = $firstHost . ' – ' . $lastHost;
} elseif ($prefix === 31) {
    // RFC 3021 point-to-point networks: both addresses may be used as endpoints.
    $usable = 2;
    $firstHost = unsignedIntToIp($networkInt);
    $lastHost = unsignedIntToIp($broadcastInt);
    $hostRange = $firstHost . ' – ' . $lastHost . ' (point-to-point)';
} else {
    // A /32 identifies one individual address; it has no separate host range.
    $usable = 1;
    $firstHost = unsignedIntToIp($networkInt);
    $lastHost = unsignedIntToIp($networkInt);
    $hostRange = $firstHost . ' (single address)';
}

$result = [
    'success' => true,
    'ip' => $ip,
    'cidr' => $prefix,
    'network' => unsignedIntToIp($networkInt),
    'networkCidr' => unsignedIntToIp($networkInt) . '/' . $prefix,
    'subnetMask' => unsignedIntToIp($maskInt),
    'blockSize' => number_format($blockSize, 0, '.', ','),
    'broadcast' => unsignedIntToIp($broadcastInt),
    'totalAddresses' => number_format($total, 0, '.', ','),
    'usableHosts' => number_format($usable, 0, '.', ','),
    'hostRange' => $hostRange,
    'firstHost' => $firstHost,
    'lastHost' => $lastHost,
    'binaryIp' => binaryIp($ip),
    'binaryMask' => binaryIp(unsignedIntToIp($maskInt)),
    'note' => $prefix === 31
        ? 'A /31 is commonly used for point-to-point links; both addresses are usable endpoints.'
        : ($prefix === 32 ? 'A /32 represents one individual IPv4 address.' : '')
];

respond(200, $result);
