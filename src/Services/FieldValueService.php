<?php

namespace Rossi\CustomFields\Services;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Support\Collection;
use InvalidArgumentException;
use Rossi\CustomFields\Contracts\FieldDefinitionContract;
use Rossi\CustomFields\Contracts\StoresFieldValues;
use Rossi\CustomFields\Support\ValueNormalizer;

class FieldValueService
{
    /**
     * @param array<int, array{field_definition_id:int, value:mixed}> $payload
     * @param Collection<int, FieldDefinitionContract>|null $definitions
     */
    public function syncFieldValues(
        StoresFieldValues $entity,
        array $payload,
        ?Collection $definitions = null,
        string $definitionForeignKey = 'field_definition_id',
        string $jsonValueColumn = 'json_value'
    ): void {
        $valuesRelation = $entity->fieldValues();
        $valuesRelation->delete();

        $definitionsById = $definitions?->keyBy(fn (FieldDefinitionContract $def): int => $def->getFieldDefinitionId()) ?? collect();

        foreach ($payload as $item) {
            if (! isset($item['field_definition_id'])) {
                throw new InvalidArgumentException('Missing field_definition_id in payload.');
            }

            $fieldDefinitionId = (int) $item['field_definition_id'];
            $rawValue = $item['value'] ?? null;

            $normalized = $rawValue;
            if ($definitionsById->has($fieldDefinitionId)) {
                /** @var FieldDefinitionContract $definition */
                $definition = $definitionsById->get($fieldDefinitionId);
                $normalized = ValueNormalizer::normalize($definition->getFieldType(), $rawValue);
            }

            $valuesRelation->create([
                $definitionForeignKey => $fieldDefinitionId,
                $jsonValueColumn => $normalized,
            ]);
        }
    }

    /**
     * @param array<int, int> $allowedDefinitionIds
     * @return array<string, array<int, mixed>>
     */
    public function validationRulesForFieldValues(array $allowedDefinitionIds): array
    {
        return [
            'fields' => ['array'],
            'fields.*.field_definition_id' => ['required', 'integer', 'in:'.implode(',', $allowedDefinitionIds)],
            'fields.*.value' => ['nullable'],
        ];
    }
}
