<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\ImmutableValue;
use KaririCode\Contract\Logging\LogProcessor;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class LogProcessorFixture implements LogProcessor
{
    public function process(ImmutableValue $record): ImmutableValue
    {
        if (!$record instanceof RecordFixture) {
            throw new \InvalidArgumentException();
        } return new RecordFixture(trim($record->message));
    }
}
