<?php

declare(strict_types=1);

namespace FocusNfe\Handlers;

use FocusNfe\Contracts\RouteHandlerInterface;
use FocusNfe\Utils\FocusNfeClient;
use InvalidArgumentException;

final class CancelamentoHandler implements RouteHandlerInterface
{
    private FocusNfeClient $client;

    public function __construct(FocusNfeClient $client)
    {
        $this->client = $client;
    }

    public function handle(array $params): array
    {
        $reference = (string)($params['reference'] ?? '');
        $justificativa = (string)($params['justificativa'] ?? '');

        if ($reference === '') {
            throw new InvalidArgumentException('params.reference is required for cancelamento.');
        }

        if ($justificativa === '') {
            throw new InvalidArgumentException('params.justificativa is required for cancelamento.');
        }

        return $this->client->delete('/nfe/' . rawurlencode($reference), [
            'justificativa' => $justificativa,
        ]);
    }
}
