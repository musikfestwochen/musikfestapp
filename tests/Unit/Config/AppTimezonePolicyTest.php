<?php

declare(strict_types=1);

it('enforces UTC application timezone policy', function () {
    expect(config('app.timezone'))->toBe('UTC');
});
