# Mapping from Categoria/CategoriaCampo/ProdutoCampo

This package models the same concepts used in:

- `Categoria` (hierarchical owner)
- `CategoriaCampo` (field definitions)
- `Produto` (target entity)
- `ProdutoCampo` (field values)

## Suggested mapping

- `Categoria` implements `DefinesFieldDefinitions` and uses `HasFieldDefinitions`
  - owner node id => `id`
  - parent column => `id_pai` (mapped by repository setup)
- `CategoriaCampo` implements `FieldDefinitionContract`
  - owner fk => `id_categoria`
  - type => `tipo_valor`
- `Produto` implements `StoresFieldValues` and uses `HasFieldValues`
- `ProdutoCampo` stores `json_value` (recommended)

## Equivalent of current inherited fields query

Current project code computes allowed category ids with ancestors and then filters `CategoriaCampo`.
In this library, use:

1) `HierarchyResolverInterface::ancestorIdsIncludingSelf($ownerId)`
2) `FieldDefinitionService::availableFieldDefinitionsForOwner(...)`

## Equivalent of current sync logic

Current project deletes all `ProdutoCampo` and recreates rows.
In this library, use:

- `FieldValueService::syncFieldValues($entity, $payload, $definitions)`

Values are normalized by definition type and stored in `json_value`.
