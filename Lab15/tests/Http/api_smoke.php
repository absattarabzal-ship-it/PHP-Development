<?php
declare(strict_types=1);

$baseUrl = $argv[1] ?? 'http://127.0.0.1:8080';

function callApi(string $method, string $path, ?string $body = null, string $contentType = 'application/json'): array
{
    global $baseUrl;
    $ch = curl_init($baseUrl . $path);
    $headers = ['Accept: application/json'];
    if ($body !== null) {
        $headers[] = 'Content-Type: ' . $contentType;
    }

    $respHeaders = [];
    curl_setopt_array($ch, [
        CURLOPT_CUSTOMREQUEST  => $method,
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_HTTPHEADER     => $headers,
        CURLOPT_POSTFIELDS     => $body,
        CURLOPT_TIMEOUT        => 5,
        CURLOPT_HEADERFUNCTION => static function ($curl, string $header) use (&$respHeaders): int {
            $parts = explode(':', $header, 2);
            if (count($parts) === 2) {
                $respHeaders[strtolower(trim($parts[0]))] = trim($parts[1]);
            }
            return strlen($header);
        },
    ]);

    $raw = curl_exec($ch);
    if ($raw === false) {
        throw new RuntimeException('cURL error: ' . curl_error($ch));
    }
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    return [$status, $respHeaders, $raw];
}

function assertOk(bool $cond, string $msg): void
{
    if (!$cond) {
        throw new RuntimeException($msg);
    }
}

$createdId = null;
$mainError = null;

try {
    // H1: GET коллекции
    [$status, , $raw] = callApi('GET', '/api/products?limit=20');
    $json = json_decode($raw, true);
    assertOk($status === 200 && isset($json['data']) && is_array($json['data']), "H1 failed ($status)");

    // H2: POST корректной записи
    $sku = 'SMK-' . random_int(10000, 99999);
    [$status, $headers, $raw] = callApi('POST', '/api/products', json_encode([
        'sku'   => $sku,
        'title' => 'Gaming Headset',
        'stock' => 42,
    ]));
    $json = json_decode($raw, true);
    assertOk($status === 201 && isset($headers['location']) && is_int($json['data']['id'] ?? null), "H2 failed ($status)");
    $createdId = $json['data']['id'];

    // H3: GET созданного ID
    [$status, , $raw] = callApi('GET', '/api/products/' . $createdId);
    $json = json_decode($raw, true);
    assertOk($status === 200 && $json['data']['sku'] === $sku && $json['data']['stock'] === 42, "H3 failed ($status)");

    // H4: POST с полем stock вне диапазона (1005)
    [$status, , $raw] = callApi('POST', '/api/products', json_encode([
        'sku'   => $sku . '-ERR',
        'title' => 'Overstock Item',
        'stock' => 1005,
    ]));
    $json = json_decode($raw, true);
    assertOk($status === 422 && isset($json['errors']['stock']), "H4 failed ($status)");

    // H5: POST со сломанным JSON
    [$status] = callApi('POST', '/api/products', '{"sku":"BROKEN"');
    assertOk($status === 400, "H5 failed ($status)");

    // H6: POST text/plain
    [$status] = callApi('POST', '/api/products', 'raw text', 'text/plain');
    assertOk($status === 415, "H6 failed ($status)");

    // H7: DELETE созданного ресурса
    [$status, , $raw] = callApi('DELETE', '/api/products/' . $createdId);
    assertOk($status === 204 && $raw === '', "H7 failed ($status)");
    $deletedId = $createdId;
    $createdId = null;

    // H8: GET удалённого ID
    [$status, , $raw] = callApi('GET', '/api/products/' . $deletedId);
    assertOk($status === 404 && !str_contains($raw, 'SQLSTATE'), "H8 failed ($status)");

    echo "OK: All 8 HTTP contract checks passed.\n";
} catch (Throwable $e) {
    $mainError = $e;
} finally {
    if ($createdId !== null) {
        try {
            callApi('DELETE', '/api/products/' . $createdId);
        } catch (Throwable $cleanupErr) {
            fwrite(STDERR, 'Cleanup error: ' . $cleanupErr->getMessage() . "\n");
        }
    }
}

if ($mainError !== null) {
    fwrite(STDERR, 'FAIL: ' . $mainError->getMessage() . "\n");
    exit(1);
}