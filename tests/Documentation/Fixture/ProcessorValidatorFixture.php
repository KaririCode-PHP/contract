<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Processor\Processor;
use KaririCode\Contract\Processor\ProcessorValidator;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class ProcessorValidatorFixture implements ProcessorValidator
{
    public function validate(Processor $processor, string $processorName, array $messages): ?array
    {
        if (!$processor instanceof TrimFixture || $processor->valid()) {
            return null;
        } $key = 'required';
        return ['code' => $key, 'message' => $messages[$processorName] ?? 'Invalid value'];
    }
}
