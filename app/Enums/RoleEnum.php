<?php

namespace App\Enums;

enum RoleEnum: int
{
    case USER = 1;
    case ADMIN = 2;

    /**
     * Get the display label for the enum case.
     */
    public function label(): string
    {
        return ucfirst(strtolower($this->name));
    }

    /**
     * Get all enum values as an array.
     */
    public static function values(): array
    {
        return array_column(self::cases(), 'value');
    }

    /**
     * Get all enum names as an array.
     */
    public static function names(): array
    {
        return array_column(self::cases(), 'name');
    }

    /**
     * Get associative array of [value => label].
     */
    public static function asArray(): array
    {
        $array = [];
        foreach (self::cases() as $case) {
            $array[$case->value] = $case->label();
        }

        return $array;
    }

    /**
     * Get enum case from int value safely.
     */
    public static function fromValue(int $value): ?self
    {
        return collect(self::cases())->first(fn ($case) => $case->value === $value);
    }

    /**
     * Get the default enum (first one by default).
     */
    public static function default(): self
    {
        return self::USER;
    }
}
