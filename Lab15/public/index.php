<?php
declare(strict_types=1);

require dirname(__DIR__) . '/vendor/autoload.php';

use App\Exception\ConflictException;
use App\Exception\NotFoundException;
use App\Exception\ValidationException;
use App\Repository\PdoProductRepository;
use App\Validation\ProductValidator;

$startTime = hrtime(true);
$requestId = bin2hex(random_bytes(8));
$method    = $_SERVER['REQUEST_METHOD'] ?? 'GET';
$uriPath   = parse_url($_SERVER['REQUEST_URI'] ?? '/', PHP_URL_PATH) ?: '/';
$routeName = preg_replace('#/\d+$#', '/{id}', $uriPath);

header('Content-Type: application/json; charset=utf-8');
header('X-Request-Id: ' . $requestId);

$logRequest = static function (int $status, string $error = '') use ($startTime, $requestId, $method, $routeName): void {
    $durationMs = round((hrtime(true) - $startTime) / 1_000_000, 2);
    $logDir = dirname(__DIR__) . '/storage';
    if (!is_dir($logDir)) {
        mkdir($logDir, 0775, true);
    }
    $line = sprintf(
        "[%s] request_id=%s method=%s route=%s status=%d duration_ms=%.2f%s\n",
        date('Y-m-d H:i:s'),
        $requestId,
        $method,
        $routeName,
        $status,
        $durationMs,
        $error !== '' ? ' error="' . str_replace(["\r", "\n"], ' ', $error) . '"' : ''
    );
    file_put_contents($logDir . '/app.log', $line, FILE_APPEND);
};

$sendJson = static function (int $status, ?array $payload = null, array $extraHeaders = []) use ($logRequest): void {
    http_response_code($status);
    foreach ($extraHeaders as $k => $v) {
        header("$k: $v");
    }
    $logRequest($status);
    if ($payload !== null && $status !== 204) {
        echo json_encode($payload, JSON_UNESCAPED_UNICODE);
    }
    exit;
};

try {
    $dsn  = (string)($_ENV['DB_DSN'] ?? getenv('DB_DSN'));
    $user = (string)($_ENV['DB_USER'] ?? getenv('DB_USER'));
    $pass = (string)($_ENV['DB_PASSWORD'] ?? getenv('DB_PASSWORD'));

    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
    $repo = new PdoProductRepository($pdo);

    if ($uriPath === '/api/products') {
        if ($method === 'GET') {
            $limit  = max(1, min(100, (int)($_GET['limit'] ?? 20)));
            $offset = max(0, (int)($_GET['offset'] ?? 0));
            $sendJson(200, ['data' => $repo->list($limit, $offset)]);
        }

        if ($method === 'POST') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (stripos($contentType, 'application/json') !== 0) {
                $sendJson(415, ['error' => 'Unsupported Media Type']);
            }
            $raw = file_get_contents('php://input');
            $data = json_decode((string)$raw, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
                $sendJson(400, ['error' => 'Malformed JSON payload']);
            }
            $valid = ProductValidator::validatePayload($data);
            $id = $repo->create($valid);
            $created = $repo->findById($id);
            $sendJson(201, ['data' => $created], ['Location' => '/api/products/' . $id]);
        }

        $sendJson(405, ['error' => 'Method Not Allowed'], ['Allow' => 'GET, POST']);
    }

    if (preg_match('#^/api/products/(\d+)$#', $uriPath, $matches)) {
        $id = (int)$matches[1];

        if ($method === 'GET') {
            $item = $repo->findById($id);
            if ($item === null) {
                throw new NotFoundException();
            }
            $sendJson(200, ['data' => $item]);
        }

        if ($method === 'PUT') {
            $contentType = $_SERVER['CONTENT_TYPE'] ?? '';
            if (stripos($contentType, 'application/json') !== 0) {
                $sendJson(415, ['error' => 'Unsupported Media Type']);
            }
            $raw = file_get_contents('php://input');
            $data = json_decode((string)$raw, true);
            if (json_last_error() !== JSON_ERROR_NONE || !is_array($data)) {
                $sendJson(400, ['error' => 'Malformed JSON payload']);
            }
            $valid = ProductValidator::validatePayload($data);
            if (!$repo->update($id, $valid)) {
                throw new NotFoundException();
            }
            $sendJson(200, ['data' => $repo->findById($id)]);
        }

        if ($method === 'DELETE') {
            if (!$repo->delete($id)) {
                throw new NotFoundException();
            }
            $sendJson(204);
        }

        $sendJson(405, ['error' => 'Method Not Allowed'], ['Allow' => 'GET, PUT, DELETE']);
    }

    throw new NotFoundException('Endpoint not found');
} catch (ValidationException $e) {
    $sendJson(422, ['error' => 'Validation failed', 'errors' => $e->errors]);
} catch (ConflictException $e) {
    $sendJson(409, ['error' => $e->getMessage()]);
} catch (NotFoundException $e) {
    $sendJson(404, ['error' => $e->getMessage()]);
} catch (\Throwable $e) {
    http_response_code(500);
    $logRequest(500, $e->getMessage());
    echo json_encode([
        'error'      => 'Internal Server Error',
        'request_id' => $requestId,
    ], JSON_UNESCAPED_UNICODE);
    exit;
}