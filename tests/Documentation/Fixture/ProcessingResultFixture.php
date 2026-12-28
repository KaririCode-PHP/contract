<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Processor\ProcessingResult;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class ProcessingResultFixture implements ProcessingResult
{
    private array $errors = [];
    private array $data = [];
    #[\Override]
    public function addError(string $property, string $errorKey, string $message): void
    {
        $this->errors[$property][] = ['errorKey' => $errorKey, 'message' => $message];
    }
    #[\Override]
    public function setProcessedData(string $property, mixed $value): void
    {
        $this->data[$property] = $value;
    }
    #[\Override]
    public function hasErrors(): bool
    {
        return $this->errors !== [];
    }
    #[\Override]
    public function getErrors(): array
    {
        return $this->errors;
    }
    #[\Override]
    public function getProcessedData(): array
    {
        return $this->data;
    }
    #[\Override]
    public function toArray(): array
    {
        return ['isValid' => !$this->hasErrors(), 'errors' => $this->errors, 'processedData' => $this->data];
    }
    #[\Override]
    public function clear(): void
    {
        $this->errors = [];
        $this->data = [];
    }
}
