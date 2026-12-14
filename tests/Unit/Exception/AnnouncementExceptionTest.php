<?php

declare(strict_types=1);

namespace Tests\Unit\Exception;

use Trumpet\Exception\AnnouncementException;

covers(AnnouncementException::class);

it('carries the message, code and previous exception', function () {
    $previous = new \RuntimeException('root');
    $e = new AnnouncementException('bad announcement', 7, $previous);

    expect($e->getMessage())->toBe('bad announcement')
        ->and($e->getCode())->toBe(7)
        ->and($e->getPrevious())->toBe($previous);
});
