<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\ImmutableValue;
use KaririCode\Contract\Logging\LogFormatter;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class FormatterFixture implements LogFormatter
{
    public function format(ImmutableValue $record): string
    {
        if (!$record instanceof RecordFixture) {
            throw new \InvalidArgumentException();
        } return $record->message;
    }
    #[\Override]
    public function formatBatch(array $records): string
    {
        return implode("\n", array_map($this->format(...), $records));
    }
}
