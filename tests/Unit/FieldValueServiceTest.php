<?php

use Rossi\CustomFields\Services\FieldValueService;
use Rossi\CustomFields\Tests\Fixtures\FieldDefinition;
use Rossi\CustomFields\Tests\Fixtures\Product;

it('syncs field values using json_value and normalization by type', function () {
    $product = Product::create();

    $textDefinition = FieldDefinition::create(['owner_id' => 1, 'name' => 'Marca', 'type' => 'text']);
    $numberDefinition = FieldDefinition::create(['owner_id' => 1, 'name' => 'Peso', 'type' => 'number']);

    $service = new FieldValueService();

    $service->syncFieldValues($product, [
        ['field_definition_id' => $textDefinition->id, 'value' => 12345],
        ['field_definition_id' => $numberDefinition->id, 'value' => '2.50'],
    ], collect([$textDefinition, $numberDefinition]));

    $values = $product->fieldValues()->orderBy('id')->get();

    expect($values)->toHaveCount(2)
        ->and($values[0]->json_value)->toBe('12345')
        ->and($values[1]->json_value)->toBe(2.5);
});

it('builds validation rules constrained by allowed ids', function () {
    $service = new FieldValueService();

    $rules = $service->validationRulesForFieldValues([10, 11, 12]);

    expect($rules['fields.*.field_definition_id'])->toContain('in:10,11,12');
});
