<?php

declare(strict_types=1);

namespace FocusNfe\Handlers;

use FocusNfe\Contracts\RouteHandlerInterface;
use FocusNfe\Utils\FocusNfeClient;
use InvalidArgumentException;

final class CreateNfeHandler implements RouteHandlerInterface
{
    private FocusNfeClient $client;

    public function __construct(FocusNfeClient $client)
    {
        $this->client = $client;
    }

    public function handle(array $params): array
    {
        $reference = (string)($params['reference'] ?? '');
        $nfeData = is_array($params['data'] ?? null) ? $params['data'] : [];

        if ($reference === '') {
            throw new InvalidArgumentException('params.reference is required for createNFe.');
        }

        if ($nfeData === []) {
            throw new InvalidArgumentException('params.data must contain NFe payload.');
        }

        return $this->client->post('/nfe/' . rawurlencode($reference), $nfeData);
    }
}
