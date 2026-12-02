<?php

test('rejects unsafe database names without touching the database', function (string $name, string $workDatabase): void {
    guardConcurrencyDatabaseName($name, $workDatabase);
})->throws(RuntimeException::class)
    ->with([
        'missing' => ['', 'villa'],
        'plain app name' => ['villa', 'villa'],
        'app-like name' => ['villa_app', 'villa'],
        'substring without boundary' => ['attestation', 'something_else'],
        'same as working database' => ['villa_test', 'villa_test'],
    ]);

test('accepts dedicated test database names', function (string $name, string $workDatabase): void {
    guardConcurrencyDatabaseName($name, $workDatabase);

    expect(true)->toBeTrue();
})->with([
    'suffix test' => ['villa_test', 'villa'],
    'ci style' => ['booking_villa_concurrency', 'villa'],
    'mid segment' => ['booking_test_local', 'villa'],
]);

test('rejects remote PostgreSQL hosts for destructive tests', function (): void {
    config()->set('database.connections.pgsql.host', 'db.internal.example');
    guardConcurrencyDatabaseHost();
})->throws(RuntimeException::class);

test('allows local PostgreSQL hosts for destructive tests', function (): void {
    config()->set('database.connections.pgsql.host', '127.0.0.1');

    guardConcurrencyDatabaseHost();

    expect(true)->toBeTrue();
});

test('the working database name comes from the .env file, not the test process', function (): void {
    $workDatabase = workDatabaseNameFromDotenv();

    expect($workDatabase)->not->toBe(':memory:')->and($workDatabase)->not->toBe('');
});
