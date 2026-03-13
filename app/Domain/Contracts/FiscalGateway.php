<?php

namespace App\Domain\Contracts;

interface FiscalGateway
{
    public function issueNfce(array $payload): array;

    public function cancelNfce(array $payload): array;

    public function status(string $accessKey): array;
}
