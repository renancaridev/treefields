<?php

namespace Rossi\CustomFields\Services;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Rossi\CustomFields\Contracts\DefinesFieldDefinitions;
use Rossi\CustomFields\Contracts\HierarchyResolverInterface;

class FieldDefinitionService
{
    public function __construct(private readonly HierarchyResolverInterface $hierarchyResolver) {}

    /**
     * @param Builder $fieldDefinitionsQuery Query for field definitions model.
     * @return EloquentCollection<int, \Illuminate\Database\Eloquent\Model>
     */
    public function availableFieldDefinitionsForOwner(
        DefinesFieldDefinitions $owner,
        Builder $fieldDefinitionsQuery,
        string $ownerForeignKey = 'owner_id'
    ): EloquentCollection {
        $ownerIds = $this->hierarchyResolver->ancestorIdsIncludingSelf($owner->getOwnerNodeId());

        return $fieldDefinitionsQuery->clone()
            ->whereIn($ownerForeignKey, $ownerIds)
            ->get();
    }

    /**
     * @return array<int, int>
     */
    public function availableFieldDefinitionIdsForOwner(
        DefinesFieldDefinitions $owner,
        Builder $fieldDefinitionsQuery,
        string $ownerForeignKey = 'owner_id',
        string $idColumn = 'id'
    ): array {
        return $this->availableFieldDefinitionsForOwner($owner, $fieldDefinitionsQuery, $ownerForeignKey)
            ->pluck($idColumn)
            ->map(static fn ($value): int => (int) $value)
            ->values()
            ->all();
    }
}
