<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging\Structural;

use KaririCode\Contract\Logging\Logger;

/**
 * LoggerAware interface.
 * Preconditions: Supply a logger appropriate for the component's scope.
 * Thread-safety: Configure before concurrent use unless replacement is explicitly safe.
 * Side effects: setLogger() changes the logger binding.
 * Example: `$component->setLogger($logger);`
 * References: Contract ADR-002 and ADR-009.
 * @category  Logging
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
