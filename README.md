# Rossi Custom Fields

Reusable Laravel/Eloquent library to model:

- field definitions owned by a hierarchical model
- field values attached to another model
- inherited fields through ancestors

The default hierarchy strategy is **adjacency list** (using `parent_id`-style relationships), with a stable contract that allows swapping to **materialized path** later without breaking the public API.

## Features

- Pluggable hierarchy resolver (`HierarchyResolverInterface`)
- Default adjacency list resolver (`AdjacencyListHierarchyResolver`)
- Materialized path resolver placeholder (`MaterializedPathHierarchyResolver`)
- Services for inherited field availability and field value sync
- Recommended `json_value` storage for field values
- Optional migration stubs

## Installation

```bash
composer require rossi/custom-fields
```

## Quick start

### 1) Configure resolver

`config/custom-fields.php`:

```php
'hierarchy' => [
    'resolver' => Rossi\CustomFields\Hierarchy\AdjacencyListHierarchyResolver::class,
],
```

### 2) Implement model contracts

- Owner model (`Categoria`) implements `DefinesFieldDefinitions`
- Field definition model (`CategoriaCampo`) implements `FieldDefinitionContract`
- Target model (`Produto`) implements `StoresFieldValues`
- Field value model (`ProdutoCampo`) implements `FieldValueContract`

### 3) Resolve inherited definitions

```php
$definitions = app(\Rossi\CustomFields\Services\FieldDefinitionService::class)
    ->availableFieldDefinitionsForOwner($categoria, CategoriaCampo::query());
```

### 4) Sync values

```php
app(\Rossi\CustomFields\Services\FieldValueService::class)
    ->syncFieldValues($produto, [
        ['field_definition_id' => 10, 'value' => ['text' => 'Bosch']],
        ['field_definition_id' => 11, 'value' => ['number' => 2.30]],
    ]);
```

## Mapping from your app

- `Categoria` => owner model with hierarchy (`id_pai`)
- `CategoriaCampo` => field definitions (`id_categoria`, `tipo_valor`)
- `Produto` => target model storing values
- `ProdutoCampo` => field values

Current app logic in `ProdutoController::getCategoriaIdsPermitidosParaCampos()` maps to the default adjacency resolver methods.

## Testing

```bash
composer test
```

## License

MIT
