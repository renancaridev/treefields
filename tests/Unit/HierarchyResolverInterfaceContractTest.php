<?php

use Rossi\CustomFields\Contracts\HierarchyResolverInterface;
use Rossi\CustomFields\Hierarchy\AdjacencyListHierarchyResolver;
use Rossi\CustomFields\Hierarchy\EloquentHierarchyNodeRepository;
use Rossi\CustomFields\Hierarchy\MaterializedPathHierarchyResolver;
use Rossi\CustomFields\Tests\Fixtures\Category;

it('keeps hierarchy resolver contract stable across strategies', function () {
    $root = Category::create(['parent_id' => null, 'path' => '/1']);
    $child = Category::create(['parent_id' => $root->id, 'path' => '/1/2']);
    $leaf = Category::create(['parent_id' => $child->id, 'path' => '/1/2/3']);

    $repository = new EloquentHierarchyNodeRepository(Category::query(), 'id', 'parent_id', 'path');

    $adjacency = new AdjacencyListHierarchyResolver($repository);
    $materialized = new MaterializedPathHierarchyResolver($repository);

    expect($adjacency)->toBeInstanceOf(HierarchyResolverInterface::class)
        ->and($materialized)->toBeInstanceOf(HierarchyResolverInterface::class)
        ->and($adjacency->ancestorIdsIncludingSelf($leaf->id))->toBe($materialized->ancestorIdsIncludingSelf($leaf->id));
});
