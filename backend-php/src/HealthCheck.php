<?php
declare(strict_types=1);

namespace App;

final class HealthCheck
{
    public static function payload(): array
    {
        return ['status' => 'ok', 'service' => 'backend-php'];
    }
}
