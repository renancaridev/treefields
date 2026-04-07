<?php

namespace Rossi\CustomFields\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

trait HasFieldDefinitions
{
    public function getOwnerNodeId(): int
    {
        return (int) $this->getAttribute($this->getKeyName());
    }

    public function fieldDefinitions(): HasMany
    {
        return $this->hasMany($this->fieldDefinitionModelClass(), $this->fieldDefinitionOwnerForeignKey());
    }

    protected function fieldDefinitionOwnerForeignKey(): string
    {
        return 'owner_id';
    }

    protected function fieldDefinitionModelClass(): string
    {
        throw new LogicException('Override fieldDefinitionModelClass() in your model.');
    }
}
