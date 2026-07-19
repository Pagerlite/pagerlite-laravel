<?php

declare(strict_types=1);

namespace Pagerlite\Laravel\Enums;

enum IncidentStatus: string
{
    case Open = 'open';
    case Acknowledged = 'acknowledged';
    case Resolved = 'resolved';

    /**
     * The Tailwind classes for this status's badge across the dashboard.
     */
    public function classes(): string
    {
        return match ($this) {
            self::Open => 'bg-rose-50 text-rose-700 border-rose-100/50',
            self::Acknowledged => 'bg-amber-50 text-amber-700 border-amber-100/50',
            self::Resolved => 'bg-emerald-50 text-emerald-700 border-emerald-100/50',
        };
    }

    public function isOpen(): bool
    {
        return $this === self::Open;
    }

    public function isResolved(): bool
    {
        return $this === self::Resolved;
    }
}
