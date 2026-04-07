<?php

namespace Rossi\CustomFields;

use Illuminate\Support\ServiceProvider;
use Rossi\CustomFields\Contracts\HierarchyResolverInterface;
use Rossi\CustomFields\Services\FieldDefinitionService;
use Rossi\CustomFields\Services\FieldValueService;

class CustomFieldsServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        $this->mergeConfigFrom(__DIR__.'/../config/custom-fields.php', 'custom-fields');

        $this->app->singleton(HierarchyResolverInterface::class, function ($app) {
            $resolverClass = (string) config('custom-fields.hierarchy.resolver');
            return $app->make($resolverClass);
        });

        $this->app->singleton(FieldDefinitionService::class, fn ($app) => new FieldDefinitionService(
            $app->make(HierarchyResolverInterface::class)
        ));

        $this->app->singleton(FieldValueService::class, fn () => new FieldValueService());
    }

    public function boot(): void
    {
        $this->publishes([
            __DIR__.'/../config/custom-fields.php' => config_path('custom-fields.php'),
        ], 'custom-fields-config');

        $this->publishes([
            __DIR__.'/../database/migrations/create_field_definitions_table.php.stub' => database_path('migrations/'.date('Y_m_d_His').'_create_field_definitions_table.php'),
            __DIR__.'/../database/migrations/create_field_values_table.php.stub' => database_path('migrations/'.date('Y_m_d_His', time() + 1).'_create_field_values_table.php'),
        ], 'custom-fields-migrations');
    }
}
