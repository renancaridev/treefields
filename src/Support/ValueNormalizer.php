<?php

namespace Rossi\CustomFields\Support;

final class ValueNormalizer
{
    /**
     * @param mixed $value
     * @return mixed
     */
    public static function normalize(string $type, $value)
    {
        return match ($type) {
            'number', 'numeric' => is_numeric($value) ? (float) $value : null,
            'integer' => is_numeric($value) ? (int) $value : null,
            'boolean', 'bool' => filter_var($value, FILTER_VALIDATE_BOOL, FILTER_NULL_ON_FAILURE),
            'text', 'string' => $value === null ? null : (string) $value,
            default => $value,
        };
    }
}
