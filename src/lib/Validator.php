<?php
final class Validator
{
    public static function string($value, int $min = 1, int $max = 255): ?string {
        if (!is_string($value)) return 'must be a string';
        $len = mb_strlen(trim($value));
        if ($len < $min) return "too short (min $min)";
        if ($len > $max) return "too long (max $max)";
        return null;
    }

    public static function decimal($value, float $min = 0.0, ?float $max = null): ?string {
        if (!is_numeric($value)) return 'must be numeric';
        $v = (float)$value;
        if ($v < $min) return "must be >= $min";
        if ($max !== null && $v > $max) return "must be <= $max";
        return null;
    }

    public static function integer($value, int $min = 0, ?int $max = null): ?string {
        if (!is_numeric($value) || (int)$value != $value) return 'must be integer';
        $v = (int)$value;
        if ($v < $min) return "must be >= $min";
        if ($max !== null && $v > $max) return "must be <= $max";
        return null;
    }

    public static function datetime($value): ?string {
        if (!is_string($value)) return 'must be a string';
        $dt = date_create($value);
        return $dt ? null : 'invalid datetime';
    }

    public static function oneOf(array $value, array $allowedKeys): ?string {
        $unknown = array_diff(array_keys($value), $allowedKeys);
        return empty($unknown) ? null : 'unknown fields: ' . implode(',', $unknown);
    }
}
