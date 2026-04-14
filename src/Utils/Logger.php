<?php

declare(strict_types=1);

namespace FocusNfe\Utils;

final class Logger
{
    private string $logsDir;

    public function __construct(string $logsDir)
    {
        $this->logsDir = rtrim($logsDir, DIRECTORY_SEPARATOR);
    }

    public function logIncomingPayload(string $requestId, string $rawPayload): void
    {
        $this->write('incoming', [
            'request_id' => $requestId,
            'payload' => $rawPayload,
        ]);
    }

    public function logRouteDispatch(string $requestId, string $action, string $router, array $params): void
    {
        $this->write('dispatch', [
            'request_id' => $requestId,
            'action' => $action,
            'router' => $router,
            'params' => $params,
        ]);
    }

    public function logError(string $requestId, string $message): void
    {
        $this->write('error', [
            'request_id' => $requestId,
            'message' => $message,
        ]);
    }

    private function write(string $type, array $data): void
    {
        if (!is_dir($this->logsDir)) {
            mkdir($this->logsDir, 0777, true);
        }

        $entry = [
            'timestamp' => date('c'),
            'type' => $type,
            'data' => $data,
        ];

        $line = json_encode($entry, JSON_UNESCAPED_UNICODE | JSON_UNESCAPED_SLASHES) . PHP_EOL;
        $filePath = $this->logsDir . DIRECTORY_SEPARATOR . date('Y-m-d') . '.log';

        file_put_contents($filePath, $line, FILE_APPEND);
    }
}
