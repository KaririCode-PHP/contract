<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Exception\Fixture;

use KaririCode\Contract\Exception\ResourceExhausted;

/**
 * Fixture: a ResourceExhausted exception; a plain readonly property
 * satisfies the interface's `{ get; }` requirement, no hook involved
 * (E-013). Example: `throw new QuotaUsedUp(retryAfterSeconds: 12);`
 */
final class QuotaUsedUp extends \RuntimeException implements ResourceExhausted
{
    public function __construct(public readonly ?int $retryAfterSeconds)
    {
        parent::__construct('The request quota of the tenant is used up.');
    }
}
