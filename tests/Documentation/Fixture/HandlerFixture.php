<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\ImmutableValue;
use KaririCode\Contract\Logging\LogHandler;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class HandlerFixture implements LogHandler
{
    /** @var list<ImmutableValue> */
    public array $records = [];
    #[\Override]
    public function handle(ImmutableValue $record): void
    {
        if ($this->isHandling($record)) {
            $this->records[] = $record;
        }
    }
    #[\Override]
    public function isHandling(ImmutableValue $record): bool
    {
        return $record instanceof RecordFixture;
    }
}
