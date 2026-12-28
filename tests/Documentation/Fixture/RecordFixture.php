<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\ImmutableValue;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class RecordFixture implements ImmutableValue
{
    public function __construct(public readonly string $message = '') {}
}
