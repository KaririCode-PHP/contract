<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Processor\ConfigurableProcessor;
use KaririCode\Contract\Processor\ValidatableProcessor;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class TrimFixture implements ConfigurableProcessor, ValidatableProcessor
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
    #[\Override]
    public function reset(): void
    {
        $this->valid = true;
    }
    #[\Override]
    public function isValid(): bool
    {
        return $this->valid;
    }
    #[\Override]
    public function getErrorKey(): ?string
    {
        return $this->valid ? null : 'required';
    }
}
