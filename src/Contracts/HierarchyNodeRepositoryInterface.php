<?php

namespace Rossi\CustomFields\Contracts;

interface HierarchyNodeRepositoryInterface
{
    /**
     * @return array<int, int|null>
     */
    public function parentMap(): array;

    /**
     * @return array<int, array<int, int>>
     */
    public function childrenMap(): array;

    public function pathForNode(int $nodeId): ?string;

    /**
     * @return array<int, int>
     */
    public function nodeIdsByPathPrefix(string $prefix): array;
}
