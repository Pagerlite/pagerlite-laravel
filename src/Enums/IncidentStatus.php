<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Enums;

enum IncidentStatus: string
{
    case Open = 'open';
    case Acknowledged = 'acknowledged';
    case Resolved = 'resolved';

    public function isOpen(): bool
    {
        return $this === self::Open;
    }

    public function isResolved(): bool
    {
        return $this === self::Resolved;
    }
}
