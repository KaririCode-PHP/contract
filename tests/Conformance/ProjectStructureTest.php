<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Conformance;

use DirectoryIterator;
use PHPUnit\Framework\Attributes\CoversNothing;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * The project structure of the KaririCode Specification (§31), measured
 * over the folders rather than asserted in prose. This package is the
 * Contract role of §31 for the whole ecosystem, so src/ holds its areas of
 * interfaces, one folder per area, and the rule of the roles of src/ does
 * not apply; tests/ holds only the three suites and what they share. A
 * folder outside the list fails here.
 */
#[CoversNothing]
final class ProjectStructureTest extends TestCase
{
    private const string ROOT = __DIR__ . '/../..';

    /** §31: the three suites; Documentation holds the prelude kcode runs the examples with, Fixture and Support what the suites share. */
    private const array TESTS = ['Conformance', 'Documentation', 'Fixture', 'Integration', 'Support', 'Unit'];

    #[Test]
    public function theTestsHoldOnlyTheSuitesAndWhatTheyShare(): void
    {
        self::assertSame([], array_values(array_diff(self::folders('tests'), self::TESTS)));
    }

    /**
     * @return list<string> the folders directly under the directory, sorted
     */
    private static function folders(string $directory): array
    {
        $folders = [];

        foreach (new DirectoryIterator(self::ROOT . '/' . $directory) as $entry) {
            if ($entry->isDir() && !$entry->isDot()) {
                $folders[] = $entry->getFilename();
            }
        }

        sort($folders);

        return $folders;
    }
}
