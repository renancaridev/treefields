<?php

namespace Rossi\CustomFields\Contracts;

interface HierarchyResolverInterface
{
    /**
     * @return array<int, int>
     */
    public function ancestorIds(int $nodeId): array;

    /**
     * @return array<int, int>
     */
    public function ancestorIdsIncludingSelf(int $nodeId): array;

    /**
     * @return array<int, int>
     */
    public function descendantIds(int $nodeId): array;
}
