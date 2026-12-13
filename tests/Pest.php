<?php

declare(strict_types=1);

use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

/*
|--------------------------------------------------------------------------
| Test Case
|--------------------------------------------------------------------------
|
| The closure you provide to your test functions is always bound to a specific PHPUnit test
| case class. By default, that class is "PHPUnit\Framework\TestCase". Of course, you may
| need to change it using the "pest()" function to bind a different classes or traits.
|
*/

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Feature');

pest()->extend(TestCase::class)
    ->use(RefreshDatabase::class)
    ->in('Integration');

pest()->extend(TestCase::class)
    ->in('Unit');

// Benchmark commands manage their own disposable databases, without test transactions.
pest()->extend(TestCase::class)
    ->in('Console');

pest()->extend(TestCase::class)
    ->in('Architecture');

pest()->tia()
    ->locally();
