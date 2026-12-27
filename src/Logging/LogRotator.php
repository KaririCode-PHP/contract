<?php

declare(strict_types=1);

namespace KaririCode\Contract\Logging;

/**
 * Decides when log files should rotate and performs rotation.
 * Defines the contract for log rotators.
 * Log rotators are responsible for rotating log files, ensuring that logs do not
 * grow indefinitely and are managed efficiently.
 * Preconditions: Use a file path authorized by the application; filesystem policy belongs to the implementation.
 * Thread-safety: Coordinate rotation of shared sinks with other writers.
 * Side effects: shouldRotate() checks rotation conditions; rotate() may modify storage.
 * Example: `if ($rotator->shouldRotate($path)) { $rotator->rotate($path); }`
 * References: Contract ADR-002; Specification §23.6.
 * @category  Logging
 * @api
 * @see       https://kariricode.org/
 */
interface LogRotator
{
    public function shouldRotate(string $filePath): bool;

    /**
     * Rotates a log file.
     *
     * This method is responsible for rotating the specified log file, such as renaming
     * it and creating a new file for future log entries.
     *
     * @param string $filename the name of the log file to be rotated
     */
    public function rotate(string $filename): void;
}
