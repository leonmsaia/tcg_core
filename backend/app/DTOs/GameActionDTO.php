<?php

namespace App\DTOs;

/**
 * Data Transfer Object for game actions.
 */
class GameActionDTO
{
    public function __construct(
        public readonly string $actionType,
        public readonly array $payload = [],
    ) {}

    /**
     * Create from array (typically from request).
     */
    public static function fromArray(array $data): self
    {
        return new self(
            actionType: $data['action_type'] ?? '',
            payload: $data['payload'] ?? [],
        );
    }

    /**
     * Check if this is a valid action type.
     */
    public function isValid(): bool
    {
        return in_array($this->actionType, [
            'PLAY_CARD',
            'ATTACK',
            'END_TURN',
            'SURRENDER',
        ]);
    }

    /**
     * Get the hand index for PLAY_CARD actions.
     */
    public function getHandIndex(): ?int
    {
        return $this->payload['hand_index'] ?? null;
    }

    /**
     * Get attacking creature instance IDs for ATTACK actions.
     */
    public function getAttackerIds(): array
    {
        return $this->payload['attacker_ids'] ?? [];
    }

    /**
     * Get target (player or creature) for ATTACK actions.
     */
    public function getTargetId(): ?string
    {
        return $this->payload['target_id'] ?? null;
    }
}

