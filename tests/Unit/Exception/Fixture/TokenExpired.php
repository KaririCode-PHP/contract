<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Unit\Exception\Fixture;

use KaririCode\Contract\Exception\ClientSafe;
use KaririCode\Contract\Exception\Unauthenticated;

/**
 * Fixture: an Unauthenticated exception that also carries a text for the
 * caller; the message stays for the logs. Example: `throw new TokenExpired('...');`
 */
final class TokenExpired extends \RuntimeException implements Unauthenticated, ClientSafe
{
    #[\Override]
    public function clientMessage(): string
    {
        return 'The access token has expired.';
    }
}
