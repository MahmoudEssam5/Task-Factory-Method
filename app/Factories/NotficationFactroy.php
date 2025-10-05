<?php

namespace App\Factories;

use App\Services\EmailChanel;
use App\Services\PushChanel;
use App\Services\SmsChanel;
use InvalidArgumentException;

class NotficationFactroy
{
    public static function create(string $type ,string $message): SmsChanel|EmailChanel|PushChanel
    {
        return match ($type) {
            'sms' => new SmsChanel(),
            'email' => new EmailChanel(),
            'Push' => new PushChanel(),
            default => throw new InvalidArgumentException('Invalid payment processor type provided.'),
        };
    }
}
