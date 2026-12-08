<?php

namespace App\Interfaces;

interface QueueDisplayInterface
{
    public function getActiveQueues(): array;

    public function getBayAvailability(): array;

    public function renderQueueTicket(int $transactionId): array;
}