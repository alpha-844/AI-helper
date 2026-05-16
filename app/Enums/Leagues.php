<?php

namespace App\Enums;

enum Leagues: string {
    case PREMIER_LEAGUE = "PL";
    case LA_LIGA = "PD";
    case SERIE_A = "SA";
    case BUNDESLIGA = "BL1";
    case LIGUE_1 = "FL1";

    /**
     * Get the human-readable name for the league.
     */
    public function label(): string
    {
        return match($this) {
            self::PREMIER_LEAGUE => 'Premier League',
            self::LA_LIGA => 'La Liga',
            self::SERIE_A => 'Serie A',
            self::BUNDESLIGA => 'Bundesliga',
            self::LIGUE_1 => 'Ligue 1',
        };
    }

    /**
     * Get all league codes as an array.
     */
    public static function allCodes(): array
    {
        return array_column(self::cases(), 'value');
    }
}
