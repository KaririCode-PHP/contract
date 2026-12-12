<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Exception\Fixture;

use KaririCode\Contract\Exception\PermissionDenied;

/** Fixture: a component exception in the PermissionDenied family. Example: `throw new TenantSuspended('...');` */
final class TenantSuspended extends \RuntimeException implements PermissionDenied {}
