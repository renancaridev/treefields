<?php

return [
    'hierarchy' => [
        'resolver' => \Rossi\CustomFields\Hierarchy\AdjacencyListHierarchyResolver::class,
    ],
    'columns' => [
        'owner_foreign_key' => 'owner_id',
        'field_definition_foreign_key' => 'field_definition_id',
        'field_value_json_column' => 'json_value',
    ],
];
