<?php

namespace Rossi\CustomFields\Contracts;

interface FieldDefinitionContract
{
    public function getFieldDefinitionId(): int;

    public function getOwnerNodeId(): int;

    public function getFieldType(): string;
}
