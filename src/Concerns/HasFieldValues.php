<?php

namespace Rossi\CustomFields\Concerns;

use Illuminate\Database\Eloquent\Relations\HasMany;
use LogicException;

trait HasFieldValues
{
    public function fieldValues(): HasMany
    {
        return $this->hasMany($this->fieldValueModelClass(), $this->fieldValueOwnerForeignKey());
    }

    protected function fieldValueOwnerForeignKey(): string
    {
        return 'entity_id';
    }

    protected function fieldValueModelClass(): string
    {
        throw new LogicException('Override fieldValueModelClass() in your model.');
    }
}
