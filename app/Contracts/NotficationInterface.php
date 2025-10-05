<?php

namespace App\Contracts;

interface NotficationInterface
{
    public function notify(array $data): bool;
}
