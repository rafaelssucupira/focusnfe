<?php

declare(strict_types=1);

namespace FocusNfe\Handlers;

use FocusNfe\Contracts\RouteHandlerInterface;
use FocusNfe\Utils\FocusNfeClient;
use InvalidArgumentException;

final class ConsultaHandler implements RouteHandlerInterface
{
    private FocusNfeClient $client;

    public function __construct(FocusNfeClient $client)
    {
        $this->client = $client;
    }

    public function handle(array $params): array
    {
        $reference = (string)($params['reference'] ?? '');

        if ($reference === '') {
            throw new InvalidArgumentException('params.reference is required for consulta.');
        }

        return $this->client->get('/nfe/' . rawurlencode($reference));
    }
}
