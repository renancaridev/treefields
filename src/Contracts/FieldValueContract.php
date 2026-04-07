<?php

namespace Rossi\CustomFields\Contracts;

interface FieldValueContract
{
    public function getFieldDefinitionId(): int;

    /**
     * @return mixed
     */
    public function getFieldValue();
}
