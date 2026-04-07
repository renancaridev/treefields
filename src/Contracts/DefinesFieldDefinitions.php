<?php

namespace Rossi\CustomFields\Contracts;

use Illuminate\Database\Eloquent\Relations\HasMany;

interface DefinesFieldDefinitions
{
    public function getOwnerNodeId(): int;

    public function fieldDefinitions(): HasMany;
}
