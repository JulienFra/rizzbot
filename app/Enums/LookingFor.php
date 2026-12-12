<?php

namespace App\Enums;

/**
 * Who the user wants to practice talking to (DatingProfile.looking_for).
 */
enum LookingFor: string
{
    case Women = 'women';
    case Men = 'men';
    case Everyone = 'everyone';

    public function label(): string
    {
        return match ($this) {
            self::Women => 'Des femmes',
            self::Men => 'Des hommes',
            self::Everyone => 'Tout le monde',
        };
    }

    /**
     * @return list<string>
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Scenario genders this user can be given. Gender-neutral scenarios fit everyone.
     *
     * @return list<MatchGender>
     */
    public function matchGenders(): array
    {
        return match ($this) {
            self::Women => [MatchGender::Woman, MatchGender::Any],
            self::Men => [MatchGender::Man, MatchGender::Any],
            self::Everyone => MatchGender::cases(),
        };
    }
}
