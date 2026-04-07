<?php

namespace Rossi\CustomFields\Contracts;

use Illuminate\Database\Eloquent\Relations\HasMany;

interface StoresFieldValues
{
    public function fieldValues(): HasMany;
}
