<?php

declare(strict_types=1);

use Pest\Rector\Set\PestSetList;
use Rector\CodeQuality\Rector\FuncCall\CompactToVariablesRector;
use Rector\Config\RectorConfig;
use Rector\Renaming\Rector\Name\RenameClassRector;
use Rector\Set\ValueObject\SetList;
use Rector\TypeDeclaration\Rector\Closure\AddClosureVoidReturnTypeWhereNoReturnRector;
use RectorLaravel\Rector\ArrayDimFetch\EnvVariableToEnvHelperRector;
use RectorLaravel\Rector\ArrayDimFetch\ServerVariableToRequestFacadeRector;
use RectorLaravel\Rector\StaticCall\CarbonToDateFacadeRector;
use RectorLaravel\Set\LaravelLevelSetList;
use RectorLaravel\Set\LaravelSetList;

return RectorConfig::configure()
    ->withPaths([
        __DIR__.'/app',
        __DIR__.'/config',
        __DIR__.'/database',
        __DIR__.'/routes',
        __DIR__.'/tests',
    ])

    ->withSkip([
        RenameClassRector::class,
        AddClosureVoidReturnTypeWhereNoReturnRector::class,
        CompactToVariablesRector::class,
        // TODO: Remove once https://github.com/driftingly/rector-laravel/issues/419 is fixed.
        EnvVariableToEnvHelperRector::class => [
            __DIR__.'/tests/Feature/PeoplecountConfigTest.php',
        ],
        // TODO: Remove once https://github.com/driftingly/rector-laravel/issues/419 is fixed.
        ServerVariableToRequestFacadeRector::class => [
            __DIR__.'/tests/Feature/PeoplecountConfigTest.php',
        ],
        // Unit tests must stay facade-free (UnitTestPurityTest)
        CarbonToDateFacadeRector::class => [
            __DIR__.'/tests/Unit',
        ],
        __DIR__.'/vendor/*',
        __DIR__.'/node_modules/*',
        __DIR__.'/storage/*',
        __DIR__.'/resources/*',
    ])

    ->withSets([
        LaravelLevelSetList::UP_TO_LARAVEL_130,
        LaravelSetList::LARAVEL_CODE_QUALITY,
        LaravelSetList::LARAVEL_COLLECTION,
        LaravelSetList::LARAVEL_ARRAYACCESS_TO_METHOD_CALL,
        LaravelSetList::LARAVEL_ARRAY_STR_FUNCTION_TO_STATIC_CALL,
        LaravelSetList::LARAVEL_CONTAINER_STRING_TO_FULLY_QUALIFIED_NAME,
        LaravelSetList::LARAVEL_ELOQUENT_MAGIC_METHOD_TO_QUERY_BUILDER,
        LaravelSetList::LARAVEL_FACADE_ALIASES_TO_FULL_NAMES,
        LaravelSetList::LARAVEL_IF_HELPERS,
        LaravelSetList::LARAVEL_LEGACY_FACTORIES_TO_CLASSES,
        SetList::DEAD_CODE,
        SetList::CODE_QUALITY,
        SetList::CODING_STYLE,
        SetList::TYPE_DECLARATION,
    ])
    ->withPhpSets()
    ->withSets([
        PestSetList::CODING_STYLE,
    ]);
