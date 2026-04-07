<?php

namespace Rossi\CustomFields\Hierarchy;

use Rossi\CustomFields\Contracts\HierarchyNodeRepositoryInterface;
use Rossi\CustomFields\Contracts\HierarchyResolverInterface;

class AdjacencyListHierarchyResolver implements HierarchyResolverInterface
{
    public function __construct(private readonly HierarchyNodeRepositoryInterface $repository) {}

    public function ancestorIds(int $nodeId): array
    {
        $parentMap = $this->repository->parentMap();
        if (! array_key_exists($nodeId, $parentMap)) {
            return [];
        }

        $ids = [];
        $seen = [$nodeId => true];
        $parentId = $parentMap[$nodeId];

        while ($parentId !== null && ! isset($seen[$parentId]) && array_key_exists($parentId, $parentMap)) {
            $ids[] = $parentId;
            $seen[$parentId] = true;
            $parentId = $parentMap[$parentId];
        }

        return $ids;
    }

    public function ancestorIdsIncludingSelf(int $nodeId): array
    {
        $parentMap = $this->repository->parentMap();
        if (! array_key_exists($nodeId, $parentMap)) {
            return [];
        }

        return [$nodeId, ...$this->ancestorIds($nodeId)];
    }

    public function descendantIds(int $nodeId): array
    {
        $childrenMap = $this->repository->childrenMap();
        if (! array_key_exists($nodeId, $childrenMap)) {
            return [];
        }

        $result = [];
        $queue = $childrenMap[$nodeId];
        $seen = [$nodeId => true];

        while ($queue !== []) {
            $current = array_shift($queue);
            if ($current === null || isset($seen[$current])) {
                continue;
            }

            $seen[$current] = true;
            $result[] = $current;
            foreach ($childrenMap[$current] ?? [] as $childId) {
                $queue[] = $childId;
            }
        }

        return $result;
    }
}
