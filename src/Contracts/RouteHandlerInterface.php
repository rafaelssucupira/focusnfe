<?php

declare(strict_types=1);

namespace FocusNfe\Contracts;

interface RouteHandlerInterface
{
    public function handle(array $params): array;
}
