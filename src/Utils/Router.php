<?php

declare(strict_types=1);

namespace FocusNfe\Utils;

use FocusNfe\Contracts\RouteHandlerInterface;
use FocusNfe\Handlers\CancelamentoHandler;
use FocusNfe\Handlers\ConsultaHandler;
use FocusNfe\Handlers\CreateNfeHandler;
use FocusNfe\Handlers\StatusHandler;
use OutOfBoundsException;

final class Router
{
    private FocusNfeClient $client;
    private Logger $logger;

    public function __construct(FocusNfeClient $client, Logger $logger)
    {
        $this->client = $client;
        $this->logger = $logger;
    }

    public function dispatch(string $action, string $router, array $params, string $requestId): array
    {
        $this->logger->logRouteDispatch($requestId, $action, $router, $params);

        $handler = $this->resolveHandler($action, $router);
        $result = $handler->handle($params);

        $statusCode = (int)($result['status_code'] ?? 500);
        $data = $result['body'] ?? [];

        return [$statusCode, $data];
    }

    private function resolveHandler(string $action, string $router): RouteHandlerInterface
    {
        $actionKey = strtolower(trim($action));
        $routerKey = strtolower(trim($router));

        $key = $actionKey . '|' . $routerKey;

        return match ($key) {
            'status|status',
            'statusapi|status' => new StatusHandler($this->client),

            'createnfe|create',
            'envionfe|create' => new CreateNfeHandler($this->client),

            'consulta|query',
            'consultanfe|query' => new ConsultaHandler($this->client),

            'cancelamento|cancel',
            'cancelnfe|cancel' => new CancelamentoHandler($this->client),

            default => throw new OutOfBoundsException('Unknown action/router combination: ' . $action . '/' . $router),
        };
    }
}
