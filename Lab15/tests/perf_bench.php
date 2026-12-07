<?php
declare(strict_types=1);

$baseUrl = $argv[1] ?? 'http://127.0.0.1:8080';
$times = [];
$errors = 0;

for ($i = 0; $i < 35; $i++) {
    $ch = curl_init($baseUrl . '/api/products?limit=20');
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true,
        CURLOPT_TIMEOUT        => 5,
    ]);

    $start = hrtime(true);
    $raw = curl_exec($ch);
    $ms = (hrtime(true) - $start) / 1_000_000;
    $status = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
    curl_close($ch);

    if ($raw === false || $status !== 200 || !is_array(json_decode($raw, true))) {
        $errors++;
        continue;
    }

    if ($i >= 5) {
        $times[] = $ms;
    }
}

sort($times, SORT_NUMERIC);
$n = count($times);
$p95 = $times[(int)ceil(0.95 * $n) - 1];
$median = ($times[14] + $times[15]) / 2;

printf("Requests: %d | Errors: %d | P50: %.2f ms | P95: %.2f ms\n", $n, $errors, $median, $p95);
echo "All 30 measurements (ms): " . implode(', ', array_map(fn($v) => number_format($v, 2), $times)) . "\n";