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

 * Runnable example (with a reference fixture where applicable):
 *
 * ```php
 * use KaririCode\Contract\Tests\Documentation\Fixture\RotatorFixture;
 *
 * $path = tempnam(sys_get_temp_dir(), 'contract-log-');
 * try {
 *     file_put_contents($path, 'hello');
 *     $rotator = new RotatorFixture();
 *     assert($rotator->shouldRotate($path));
 *     $rotator->rotate($path);
 *     assert(file_get_contents($path . '.1') === 'hello');
 * } finally {
 *     foreach ([$path, $path . '.1'] as $file) { if (is_file($file)) { unlink($file); } }
 * }
 * ```
 *
 * References: Contract ADR-002; Specification §23.6.
 * @category  Logging
 * @deprecated 2.18.0 Use RotatingFileHandler and RotationPolicy; removed in Contract 3.0.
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
