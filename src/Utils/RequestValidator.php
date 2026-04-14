<?php

declare(strict_types=1);

namespace FocusNfe\Utils;

use InvalidArgumentException;

final class RequestValidator
{
    public static function validate(string $rawBody): array
    {
        if ($rawBody === '') {
            throw new InvalidArgumentException('Request body is empty.');
        }

        $payload = json_decode($rawBody, true);

        if (!is_array($payload) || json_last_error() !== JSON_ERROR_NONE) {
            throw new InvalidArgumentException('Invalid JSON payload.');
        }

        $action = (string)($payload['action'] ?? '');
        $router = (string)($payload['router'] ?? '');

        if ($action === '' || $router === '') {
            throw new InvalidArgumentException('Fields action and router are required.');
        }

        $params = $payload['params'] ?? [];
        if (!is_array($params)) {
            throw new InvalidArgumentException('Field params must be an object.');
        }

        $credentials = $payload['credentials'] ?? null;
        if (!is_array($credentials)) {
            throw new InvalidArgumentException('Field credentials is required and must be an object.');
        }

        $token = (string)($credentials['token'] ?? '');
        if ($token === '') {
            throw new InvalidArgumentException('credentials.token is required.');
        }

        $baseUrl = (string)($credentials['base_url'] ?? 'https://homologacao.focusnfe.com.br'); //homologacao

        return [
            'action' => $action,
            'router' => $router,
            'params' => $params,
            'token' => $token,
            'base_url' => $baseUrl,
        ];
    }
}
