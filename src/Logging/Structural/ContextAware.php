<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Structural;

/**
 * Gives a logger the data that every record of an operation repeats, such as
 * a request or job identifier.
 * Context is additional information that can be included in log records.
 * Preconditions: Use supported context keys and exclude secrets or unnecessary personal data.
 * Thread-safety: Do not assume concurrent context changes are isolated.
 * Side effects: withContext() supplies context; whether it copies or modifies state depends on implementation.
 * Example: `$scoped = $logger->withContext(['job' => 'fixture']);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * $logger = new LoggerFixture();
 * $scoped = $logger->withContext(['job' => 'demo']);
 * assert($scoped->getContext() === ['job' => 'demo']);
 * assert($logger->getContext() === []);
 * ```
 *
 * References: Contract ADR-002; Specification §23.6.
 * @category  Logging
 * @deprecated 2.18.0 Use PSR-3 context argument or immutable LogEntry; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface ContextAware
{
    /**
     * Sets the context for the current instance.
     *
     * @param array<array-key, mixed> $context the context data to set
     *
     * @return self returns the current instance to allow method chaining
     */
    public function withContext(array $context): self;

    /**
     * Retrieves the current context.
     *
     * @return array<array-key, mixed> the current context data
     */
    public function getContext(): array;
}
