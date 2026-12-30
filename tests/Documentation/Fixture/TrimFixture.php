<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Processor\ConfigurableProcessor;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class TrimFixture implements ConfigurableProcessor
{
    private bool $valid = true;
    private int $minimum = 1;
    #[\Override]
    public function configure(array $options): void
    {
        $minimum = $options['minimum'] ?? 1;
        if (!is_int($minimum) || $minimum < 1) {
            throw new \InvalidArgumentException();
        } $this->minimum = $minimum;
    }
    #[\Override]
    public function process(mixed $input): mixed
    {
        if (!is_string($input)) {
            throw new \InvalidArgumentException();
        } $output = trim($input);
        $this->valid = strlen($output) >= $this->minimum;
        return $output;
    }
    public function valid(): bool
    {
        return $this->valid;
    }
}
