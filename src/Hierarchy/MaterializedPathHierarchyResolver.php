<?php

namespace Rossi\CustomFields\Hierarchy;

use Rossi\CustomFields\Contracts\HierarchyNodeRepositoryInterface;
use Rossi\CustomFields\Contracts\HierarchyResolverInterface;

class MaterializedPathHierarchyResolver implements HierarchyResolverInterface
{
    public function __construct(
        private readonly HierarchyNodeRepositoryInterface $repository,
        private readonly string $separator = '/'
    ) {}

    public function ancestorIds(int $nodeId): array
    {
        $path = $this->repository->pathForNode($nodeId);
        if ($path === null || $path === '') {
            return [];
        }

        $parts = array_filter(explode($this->separator, trim($path, $this->separator)));
        $ids = array_map(static fn (string $part): int => (int) $part, $parts);

        return array_values(array_filter($ids, static fn (int $id): bool => $id !== $nodeId));
    }

    public function ancestorIdsIncludingSelf(int $nodeId): array
    {
        $path = $this->repository->pathForNode($nodeId);
        if ($path === null || $path === '') {
            return [];
        }

        $parts = array_filter(explode($this->separator, trim($path, $this->separator)));

        return array_map(static fn (string $part): int => (int) $part, $parts);
    }

    public function descendantIds(int $nodeId): array
    {
        $path = $this->repository->pathForNode($nodeId);
        if ($path === null || $path === '') {
            return [];
        }

        $prefix = rtrim($path, $this->separator).$this->separator;
        $ids = $this->repository->nodeIdsByPathPrefix($prefix);

        return array_values(array_filter($ids, static fn (int $id): bool => $id !== $nodeId));
    }
}
