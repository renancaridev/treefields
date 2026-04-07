<?php

use Rossi\CustomFields\Hierarchy\AdjacencyListHierarchyResolver;
use Rossi\CustomFields\Hierarchy\EloquentHierarchyNodeRepository;
use Rossi\CustomFields\Services\FieldDefinitionService;
use Rossi\CustomFields\Tests\Fixtures\Category;
use Rossi\CustomFields\Tests\Fixtures\FieldDefinition;

it('returns inherited field definitions for owner and ancestors', function () {
    $root = Category::create(['parent_id' => null, 'path' => '/1']);
    $child = Category::create(['parent_id' => $root->id, 'path' => '/1/2']);
    $leaf = Category::create(['parent_id' => $child->id, 'path' => '/1/2/3']);

    FieldDefinition::create(['owner_id' => $root->id, 'name' => 'Marca', 'type' => 'text']);
    FieldDefinition::create(['owner_id' => $child->id, 'name' => 'Peso', 'type' => 'number']);
    FieldDefinition::create(['owner_id' => 9999, 'name' => 'Ignore', 'type' => 'text']);

    $resolver = new AdjacencyListHierarchyResolver(
        new EloquentHierarchyNodeRepository(Category::query(), 'id', 'parent_id', 'path')
    );
    $service = new FieldDefinitionService($resolver);

    $definitions = $service->availableFieldDefinitionsForOwner($leaf, FieldDefinition::query(), 'owner_id');

    expect($definitions->pluck('name')->all())->toBe(['Marca', 'Peso']);
});
