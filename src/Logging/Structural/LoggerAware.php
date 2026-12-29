<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Structural;

use KaririCode\Contract\Logging\Logger;

/**
 * Lets the application give a component the logger it writes to.
 * Preconditions: Supply a logger appropriate for the component's scope.
 * Thread-safety: Configure before concurrent use unless replacement is explicitly safe.
 * Side effects: setLogger() changes the logger binding.
 * Example: `$component->setLogger($logger);`

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerAwareFixture;
 *
 * use KaririCode\Contract\Tests\Documentation\Fixture\LoggerFixture;
 *
 * $component = new LoggerAwareFixture();
 * $logger = new LoggerFixture();
 * $component->setLogger($logger);
 * $component->report('hello');
 * assert($logger->messages === ['hello']);
 * ```
 *
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
 * @deprecated 2.18.0 Use constructor-injected PSR-3 LoggerInterface; removed in Contract 3.0.
 * @api
 * @see       https://kariricode.org/
 */
interface LoggerAware
{
    /**
     * Sets a logger instance on the object.
     */
    public function setLogger(Logger $logger): void;
}
