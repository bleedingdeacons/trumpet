<?php

declare(strict_types=1);

namespace Tests\Unit;

use Unity\Testing\UnityAbsent;

/*
 * Trumpet with no Unity: switched off, or on with its kill switch set, as it
 * is for a moment in every deploy of Unity. Trumpet logs through Unity's
 * HasLogger, so none of its classes that do can be loaded then, and its main
 * file must not reach one. Each case runs in a process of its own.
 */

// No covers(): nothing here runs in this process.

it('starts without Unity', function (bool $admin) {
    $run = UnityAbsent::load(dirname(__DIR__, 2) . '/trumpet.php', admin: $admin);

    expect($run->error)->toBeNull()
        ->and($run->loggers)->toBe([]);
})->with(['a page' => false, 'an admin page' => true]);

it('can be deactivated without Unity', function () {
    $run = UnityAbsent::load(dirname(__DIR__, 2) . '/trumpet.php', 'deactivate', admin: true);

    expect($run->error)->toBeNull()
        ->and($run->loggers)->toBe([]);
});
