<?php

namespace App\Services;

use App\Contracts\NotficationInterface;

class EmailChanel implements NotficationInterface
{
    public function send(string $message): string
    {
        return $message;
    }

    public function notify(array $data): bool
    {
        // TODO: Implement notify() method.
    }
}
