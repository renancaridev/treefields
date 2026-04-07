<?php

namespace Rossi\CustomFields\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Rossi\CustomFields\Contracts\FieldValueContract;

class FieldValue extends Model implements FieldValueContract
{
    protected $table = 'field_values';

    protected $guarded = [];

    protected function casts(): array
    {
        return [
            'json_value' => 'array',
        ];
    }

    public function getFieldDefinitionId(): int
    {
        return (int) $this->field_definition_id;
    }

    public function getFieldValue(): mixed
    {
        return $this->json_value;
    }
}
