<?php
require_once (__DIR__ . '/vendor/autoload.php');

use FocusNfe\Utils\FocusNfeClient;
use FocusNfe\Utils\JsonResponse;
use FocusNfe\Utils\Logger;
use FocusNfe\Utils\RequestValidator;
use FocusNfe\Utils\Router;

header('Content-Type: application/json; charset=utf-8');

$rawBody = file_get_contents('php://input') ?: '';

//remover depois e substituir por phpunit
if ($rawBody === '' && PHP_SAPI === 'cli') {
    $rawBody = stream_get_contents(STDIN) ?: '';
}

$requestId = bin2hex(random_bytes(8));

$logger = new Logger(__DIR__ . '/logs');
$logger->logIncomingPayload($requestId, $rawBody);

try {
    $validatedRequest = RequestValidator::validate($rawBody);
} catch (\InvalidArgumentException $exception) {
    JsonResponse::send(400, [
        'ok' => false,
        'error' => $exception->getMessage(),
        'request_id' => $requestId,
    ]);
}

$action = $validatedRequest['action'];
$router = $validatedRequest['router'];
$params = $validatedRequest['params'];
$token = $validatedRequest['token'];
$baseUrl = $validatedRequest['base_url'];

$client = new FocusNfeClient($token, $baseUrl);
$appRouter = new Router($client, $logger);

try {
    [$statusCode, $data] = $appRouter->dispatch($action, $router, $params, $requestId);
    JsonResponse::send($statusCode, [
        'ok' => $statusCode >= 200 && $statusCode < 300,
        'request_id' => $requestId,
        'data' => $data,
    ]);
} catch (OutOfBoundsException $exception) {
    $logger->logError($requestId, $exception->getMessage());

    JsonResponse::send(404, [
        'ok' => false,
        'error' => 'Route not found.',
        'details' => $exception->getMessage(),
        'request_id' => $requestId,
    ]);
} catch (InvalidArgumentException $exception) {
    $logger->logError($requestId, $exception->getMessage());

    JsonResponse::send(422, [
        'ok' => false,
        'error' => 'Validation failed.',
        'details' => $exception->getMessage(),
        'request_id' => $requestId,
    ]);
} catch (RuntimeException $exception) {
    $logger->logError($requestId, $exception->getMessage());

    JsonResponse::send(502, [
        'ok' => false,
        'error' => 'Focus NFe integration failed.',
        'details' => $exception->getMessage(),
        'request_id' => $requestId,
    ]);
} catch (Throwable $exception) {
    $logger->logError($requestId, $exception->getMessage());

    JsonResponse::send(500, [
        'ok' => false,
        'error' => 'Internal server error.',
        'details' => $exception->getMessage(),
        'request_id' => $requestId,
    ]);
}
