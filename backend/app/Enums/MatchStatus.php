<?php

namespace App\Enums;

/**
 * Enum representing the status of a match.
 */
enum MatchStatus: string
{
    case PENDING = 'PENDING';
    case ONGOING = 'ONGOING';
    case FINISHED = 'FINISHED';

    /**
     * Get a human-readable label for this status.
     */
    public function label(): string
    {
        return match($this) {
            self::PENDING => 'Waiting for players',
            self::ONGOING => 'In progress',
            self::FINISHED => 'Completed',
        };
    }
}

