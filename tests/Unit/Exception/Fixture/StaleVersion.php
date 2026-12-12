<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Exception\Fixture;

use KaririCode\Contract\Exception\Conflict;

/** Fixture: a component exception in Conflict, a subfamily of Runtime. Example: `throw new StaleVersion('...');` */
final class StaleVersion extends \RuntimeException implements Conflict {}
