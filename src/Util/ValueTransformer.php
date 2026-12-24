<?php

declare(strict_types=1);

namespace FFTTApi\Util;

use BackedEnum;
use Carbon\Carbon;

final readonly class ValueTransformer
{
    public static function nullOrFloat(mixed $value): ?float
    {
        return self::notEmpty($value) && is_numeric($value) ? (float)$value : null;
    }

    public static function nullOrString(mixed $value): ?string
    {
        return self::notEmpty($value) && is_string($value) ? $value : null;
    }

    public static function nullOrInt(mixed $value, bool $zeroIncluded = true): ?int
    {
        $valid = self::notEmpty($value) && is_numeric($value);

        if (!$zeroIncluded) {
            $valid = $valid && $value !== '0';
        }

        return $valid ? (int)$value : null;
    }

    public static function nullOrDate(mixed $value, string $format = 'd/m/Y'): ?Carbon
    {
        return self::notEmpty($value) && is_string($value) ? DateTimeUtils::date($value, $format) : null;
    }

    /**
     * @template T of BackedEnum
     * @param class-string<T> $enum
     * @return T|null
     */
    public static function nullOrEnum(mixed $value, string $enum): ?BackedEnum
    {
        return self::notEmpty($value) ? $enum::from($value) : null;
    }

    /**
     * @template T of BackedEnum
     * @param class-string<T> $enum
     * @return T[]
     */
    public static function multipleEnumItems(mixed $value, string $enum, string $separator = ','): array
    {
        if (!self::notEmpty($value)) {
            return [];
        }

        if (str_contains($value, $separator)) {
            return array_map(fn (string $item) => $enum::from(mb_trim($item)), explode($separator, $value));
        }

        return [$enum::from($value)];
    }

    public static function exists(mixed $value): bool
    {
        return self::notEmpty($value);
    }

    public static function allExists(mixed ...$values): bool
    {
        return array_reduce($values, fn (bool $carry, mixed $value) => $carry && self::notEmpty($value), true);
    }

    private static function notEmpty(mixed $value): bool
    {
        $valid = isset($value);

        if (is_string($value)) {
            return $value !== '';
        }

        if (is_array($value)) {
            return $value !== [];
        }

        return $valid;
    }
}
