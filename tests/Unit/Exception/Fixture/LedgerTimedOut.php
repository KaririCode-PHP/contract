<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Exception\Fixture;

use KaririCode\Contract\Exception\DeadlineExceeded;

/** Fixture: a component exception in DeadlineExceeded, a subfamily of Runtime. Example: `throw new LedgerTimedOut('...');` */
final class LedgerTimedOut extends \RuntimeException implements DeadlineExceeded {}
