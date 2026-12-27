<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Conformance;

use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The document-level obligation of ASVS 5.0 V15.1.1, not an assertion
 * about how a maintainer responds to an actual incident.
 */
#[CoversNothing]
final class SecurityPolicyTest extends TestCase
{
    #[Test]
    public function declaresTheOwnerApprovedRemediationTargets(): void
    {
        $policy = file_get_contents(__DIR__ . '/../../SECURITY.md');
        self::assertIsString($policy);

        self::assertStringContainsString('| Critical or exploited | Immediate | 7 days |', $policy);
        self::assertStringContainsString('| High | Promptly, within 14 days | 30 days |', $policy);
        self::assertStringContainsString('| Medium | Within 14 days | 90 days |', $policy);
        self::assertStringContainsString('| Low (including low-risk maintenance) | Within 14 days | 180 days |', $policy);
        self::assertStringContainsString('compensating mitigation', $policy);
        self::assertStringContainsString('specific expiry date', $policy);
        self::assertStringContainsString('not a waiver of G6', $policy);
        self::assertStringContainsString('Acknowledge within 7 calendar days', $policy);
    }
}
