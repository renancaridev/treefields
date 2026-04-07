<?php

namespace Rossi\CustomFields\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Rossi\CustomFields\Contracts\FieldDefinitionContract;

class FieldDefinition extends Model implements FieldDefinitionContract
{
    protected $table = 'field_definitions';

    protected $guarded = [];

    public function getFieldDefinitionId(): int
    {
        return (int) $this->id;
    }

    public function getOwnerNodeId(): int
    {
        return (int) $this->owner_id;
    }

    public function getFieldType(): string
    {
        return (string) $this->type;
    }
}
