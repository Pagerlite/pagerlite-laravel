<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Enums;

enum IncidentEventType: string
{
    case Created = 'created';
    case Notified = 'notified';
    case Escalated = 'escalated';
    case Acknowledged = 'acknowledged';
    case Resolved = 'resolved';
}
