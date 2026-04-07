<?php

namespace Rossi\CustomFields\Tests\Fixtures;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Rossi\CustomFields\Concerns\HasFieldDefinitions;
use Rossi\CustomFields\Contracts\DefinesFieldDefinitions;

class Category extends Model implements DefinesFieldDefinitions
{
    use HasFieldDefinitions;

    protected $table = 'categories';

    protected $guarded = [];

    protected function fieldDefinitionModelClass(): string
    {
        return FieldDefinition::class;
    }

    protected function fieldDefinitionOwnerForeignKey(): string
    {
        return 'owner_id';
    }

    public function children(): HasMany
    {
        return $this->hasMany(self::class, 'parent_id');
    }
}
