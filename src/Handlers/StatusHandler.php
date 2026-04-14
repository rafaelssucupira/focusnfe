<?php

declare(strict_types=1);

namespace FocusNfe\Handlers;

use FocusNfe\Contracts\RouteHandlerInterface;
use FocusNfe\Utils\FocusNfeClient;

final class StatusHandler implements RouteHandlerInterface
{
    private FocusNfeClient $client;

    public function __construct(FocusNfeClient $client)
    {
        $this->client = $client;
    }

    public function handle(array $params): array
    {
        $path = (string)($params['path'] ?? '/status');
        return $this->client->get($path);
    }
}
