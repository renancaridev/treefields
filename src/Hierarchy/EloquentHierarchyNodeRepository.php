<?php

namespace Rossi\CustomFields\Hierarchy;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Rossi\CustomFields\Contracts\HierarchyNodeRepositoryInterface;

class EloquentHierarchyNodeRepository implements HierarchyNodeRepositoryInterface
{
    public function __construct(
        private readonly Builder $query,
        private readonly string $idColumn = 'id',
        private readonly string $parentColumn = 'parent_id',
        private readonly string $pathColumn = 'path'
    ) {}

    public function parentMap(): array
    {
        return $this->query->clone()
            ->select([$this->idColumn, $this->parentColumn])
            ->get()
            ->pluck($this->parentColumn, $this->idColumn)
            ->map(static fn ($value) => $value === null ? null : (int) $value)
            ->toArray();
    }

    public function childrenMap(): array
    {
        /** @var array<int, int|null> $parentMap */
        $parentMap = $this->parentMap();
        $childrenMap = [];

        foreach ($parentMap as $id => $parentId) {
            $childrenMap[$id] ??= [];

            if ($parentId !== null) {
                $childrenMap[$parentId] ??= [];
                $childrenMap[$parentId][] = $id;
            }
        }

        return $childrenMap;
    }

    public function pathForNode(int $nodeId): ?string
    {
        /** @var Model|null $node */
        $node = $this->query->clone()
            ->select([$this->idColumn, $this->pathColumn])
            ->where($this->idColumn, $nodeId)
            ->first();

        if ($node === null) {
            return null;
        }

        /** @var string|null $path */
        $path = $node->getAttribute($this->pathColumn);

        return $path;
    }

    public function nodeIdsByPathPrefix(string $prefix): array
    {
        return $this->query->clone()
            ->where($this->pathColumn, 'like', $prefix.'%')
            ->pluck($this->idColumn)
            ->map(static fn ($value): int => (int) $value)
            ->values()
            ->all();
    }
}
