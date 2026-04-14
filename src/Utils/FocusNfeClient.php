<?php

declare(strict_types=1);

namespace FocusNfe\Utils;

use RuntimeException;

final class FocusNfeClient
{
    private string $token;
    private string $baseUrl;
    private int $timeout;

    public function __construct(string $token, string $baseUrl, int $timeout = 30)
    {
        $this->token = $token;
        $this->baseUrl = rtrim($baseUrl, '/');
        $this->timeout = $timeout;
    }

    public function get(string $path): array
    {
        return $this->request('GET', $path);
    }

    public function post(string $path, array $body): array
    {
        return $this->request('POST', $path, $body);
    }

    public function delete(string $path, array $body = []): array
    {
        return $this->request('DELETE', $path, $body === [] ? null : $body);
    }

    private function request(string $method, string $path, ?array $body = null): array
    {
        $url = $this->baseUrl . '/' . ltrim($path, '/');
        $curl = curl_init($url);

        if ($curl === false) {
            throw new RuntimeException('Unable to initialize cURL.');
        }

        $headers = [
            'Accept: application/json',
            'Content-Type: application/json',
        ];

        curl_setopt_array($curl, [
            CURLOPT_CUSTOMREQUEST => $method,
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT => $this->timeout,
            CURLOPT_HTTPHEADER => $headers,
            CURLOPT_USERPWD => $this->token . ':',
        ]);

        if ($body !== null) {
            $encodedBody = json_encode($body, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES);
            curl_setopt($curl, CURLOPT_POSTFIELDS, $encodedBody);
        }

        $rawResponse = curl_exec($curl);

        if ($rawResponse === false) {
            $error = curl_error($curl);
            curl_close($curl);
            throw new RuntimeException('Focus NFe request failed: ' . $error);
        }

        $statusCode = (int)curl_getinfo($curl, CURLINFO_HTTP_CODE);
        curl_close($curl);

        $decoded = json_decode($rawResponse, true);

        return [
            'status_code' => $statusCode,
            'body' => json_last_error() === JSON_ERROR_NONE ? $decoded : ['raw' => $rawResponse],
        ];
    }
}
