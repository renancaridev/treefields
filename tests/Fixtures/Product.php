<?php

namespace Rossi\CustomFields\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Rossi\CustomFields\Concerns\HasFieldValues;
use Rossi\CustomFields\Contracts\StoresFieldValues;

class Product extends Model implements StoresFieldValues
{
    use HasFieldValues;

    protected $table = 'products';

    protected $guarded = [];

    protected function fieldValueModelClass(): string
    {
        return FieldValue::class;
    }

    protected function fieldValueOwnerForeignKey(): string
    {
        return 'entity_id';
    }
}
