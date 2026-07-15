<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Enums;

enum IncidentStatus: string
{
    case Open = 'open';
    case Acknowledged = 'acknowledged';
    case Resolved = 'resolved';
}
