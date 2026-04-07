<?php

namespace Rossi\CustomFields\Validation;

use Illuminate\Validation\Rule;

final class FieldValueRules
{
    /**
     * @param array<int, int> $allowedDefinitionIds
     * @return array<string, array<int, mixed>>
     */
    public static function make(array $allowedDefinitionIds): array
    {
        return [
            'fields' => ['array'],
            'fields.*.field_definition_id' => ['required', 'integer', Rule::in($allowedDefinitionIds)],
            'fields.*.value' => ['nullable'],
        ];
    }
}
