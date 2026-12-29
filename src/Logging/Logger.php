<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

use KaririCode\Contract\Logging\Behavioral\Loggable;

/**
 * Names a logger and provides its emission operations.
 * Preconditions: Use configured levels and context policy; avoid logging credentials.
 * Thread-safety: Sink ordering and synchronization belong to the implementation.
 * Side effects: Inherited emission methods may write a log; getName() reads its name.
 * Example: `$logger->notice('Worker started');`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * $logger = new LoggerFixture();
 * $logger->info('Worker started');
 * assert($logger->messages === ['Worker started']);
 * ```
 *
 * References: Contract ADR-002; PSR-3 logging vocabulary.
 * @category  Logging
 * @deprecated 2.18.0 Use PSR-3 LoggerInterface; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface Logger extends Loggable
{
    public function getName(): string;
}
