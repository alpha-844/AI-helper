<?php

namespace App\Enums;

enum FixtureStatus: string {
    case SCHEDULED = 'SCHEDULED';
    case TIMED = 'TIMED';
    case IN_PLAY = 'IN_PLAY';
    case PAUSED = 'PAUSED';
    case FINISHED = 'FINISHED';
    case POSTPONED = 'POSTPONED';
    case CANCELLED = 'CANCELLED';
    case SUSPENDED = 'SUSPENDED';

    /**
     * Whether predictions can still be made/edited for this status.
     */
    public function isEditable(): bool
    {
        return in_array($this, [
            self::SCHEDULED,
            self::TIMED,
            self::POSTPONED,
        ]);
    }

    /**
     * Whether the match is currently being played.
     */
    public function isLive(): bool
    {
        return in_array($this, [
            self::IN_PLAY,
            self::PAUSED,
        ]);
    }

    /**
     * Whether the match has a final result.
     */
    public function isFinished(): bool
    {
        return $this === self::FINISHED;
    }

    /**
     * Get all editable status values as an array.
     */
    public static function editableValues(): array
    {
        return [
            self::SCHEDULED->value,
            self::TIMED->value,
            self::POSTPONED->value,
        ];
    }
}