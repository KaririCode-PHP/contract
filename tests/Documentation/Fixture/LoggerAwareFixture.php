<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Documentation\Fixture;

use KaririCode\Contract\Logging\Logger;
use KaririCode\Contract\Logging\Structural\LoggerAware;

/** Minimal in-memory documentation fixture; not a production adapter. */
final class LoggerAwareFixture implements LoggerAware
{
    private ?Logger $logger = null;
    #[\Override]
    public function setLogger(Logger $logger): void
    {
        $this->logger = $logger;
    }
    public function report(string $message): void
    {
        ($this->logger ?? throw new \LogicException())->info($message);
    }
}
