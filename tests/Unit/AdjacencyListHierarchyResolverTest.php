<?php

use Rossi\CustomFields\Hierarchy\AdjacencyListHierarchyResolver;
use Rossi\CustomFields\Hierarchy\EloquentHierarchyNodeRepository;
use Rossi\CustomFields\Tests\Fixtures\Category;

it('resolves ancestors and descendants with adjacency list', function () {
    $root = Category::create(['parent_id' => null, 'path' => '/1']);
    $child = Category::create(['parent_id' => $root->id, 'path' => '/1/2']);
    $leaf = Category::create(['parent_id' => $child->id, 'path' => '/1/2/3']);

    $repository = new EloquentHierarchyNodeRepository(Category::query(), 'id', 'parent_id', 'path');
    $resolver = new AdjacencyListHierarchyResolver($repository);

    expect($resolver->ancestorIds($leaf->id))->toBe([$child->id, $root->id])
        ->and($resolver->ancestorIdsIncludingSelf($leaf->id))->toBe([$leaf->id, $child->id, $root->id])
        ->and($resolver->descendantIds($root->id))->toBe([$child->id, $leaf->id]);
});
