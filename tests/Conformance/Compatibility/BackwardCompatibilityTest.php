<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Conformance\Compatibility;

use PHPUnit\Framework\Attributes\DataProvider;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;

/**
 * Checks the exact authorized major-version delta against the 2.8.6, 2.9.0,
 * 2.10.0, 2.11.0, 2.12.3, 2.13.0, 2.14.1, 2.15.0 and 2.16.1
 * snapshots, retaining their original public API records.
 *
 * Except for the enumerated major-version changes, inherited types are frozen. A new method, parameter or parent
 * interface on an inherited interface would break its implementers, so it
 * is reported like any other difference; additions are new types only.
 *
 * Each fixture was captured by Reflection with dump-api.php before the next
 * release changed anything: 2.8.6 from the untouched Packagist dist, 2.9.0
 * and 2.10.0 from their release tarballs, 2.11.0 from its commit on main
 * (62dea5b), 2.12.3 from the sources of its signed tag (14b1de4) in CI run
 * 49022287397, 2.13.0 from the sources of its tag (ed1bd0f) in CI run
 * 49033399425, 2.14.1 from the sources of its tag (2a473c4) in CI run
 * 49056129800, 2.16.1 from the sources of its tag (021b135) before 2.17.0
 * changed anything. Docblocks are not part of them.
 */
final class BackwardCompatibilityTest extends TestCase
{
    private const array RELEASES = [
        '2.8.6' => ['reference' => '35935418be93009a1ce389460e6fbf87353f0dd7', 'types' => 54],
        '2.9.0' => ['reference' => 'sha256:86b11923ea913650a8c4a3e877be4c734057ace9b40d0e434ba985f1b2946217', 'types' => 59],
        '2.10.0' => ['reference' => 'sha256:7197a54377da3aaee7d3c0f82f01ff0686e312cf08a8bd099ac6d9c39bc6cbb4', 'types' => 64],
        '2.11.0' => ['reference' => '62dea5b1b093720292596fface927dac92d7a2ea', 'types' => 76],
        '2.12.3' => ['reference' => '14b1de474fdb6767243cc6c6d02d76269f862d6c', 'types' => 79],
        '2.13.0' => ['reference' => 'ed1bd0f6f24398b6c46a6c59874d3197841065ee', 'types' => 83],
        '2.14.1' => ['reference' => '2a473c478216598bbae328216ed0ba63363ab80b', 'types' => 89],
        '2.15.0' => ['reference' => '494b36681b69c23092b20a3032b50c0b8c694bbf', 'types' => 91],
        '2.16.1' => ['reference' => '021b13589816d1875a963b749d2b0559704b9015', 'types' => 93],
    ];

    private const array REMOVED_DI_CONTRACTS = [
        'KaririCode\\Contract\\DI\\Compiler: removed',
        'KaririCode\\Contract\\DI\\Container: removed',
        'KaririCode\\Contract\\DI\\Definition: removed',
        'KaririCode\\Contract\\DI\\Provider: removed',
    ];

    private const array COLLECTION_CHANGES = [
        'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection.properties.order: added to an inherited type',
        'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection.methods.getMaximum: removed',
        'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection.methods.getMinimum: removed',
        'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection.methods.getOrder: removed',
        'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection.methods.maximum: added to an inherited type',
        'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection.methods.minimum: added to an inherited type',
        'KaririCode\\Contract\\DataStructure\\Structural\\Collection.methods.getItems: removed',
        'KaririCode\\Contract\\DataStructure\\Structural\\Collection.methods.items: added to an inherited type',
    ];

    private const array RETIRED_CONTRACTS = [
        'KaririCode\\Contract\\Logging\\Behavioral\\Configurable: removed',
        'KaririCode\\Contract\\Logging\\Behavioral\\Loggable: removed',
        'KaririCode\\Contract\\Logging\\Behavioral\\LoggerConfigurable: removed',
        'KaririCode\\Contract\\Logging\\LogFormatter: removed',
        'KaririCode\\Contract\\Logging\\LogHandler: removed',
        'KaririCode\\Contract\\Logging\\LogLevel: removed',
        'KaririCode\\Contract\\Logging\\LogProcessor: removed',
        'KaririCode\\Contract\\Logging\\LogRotator: removed',
        'KaririCode\\Contract\\Logging\\Logger: removed',
        'KaririCode\\Contract\\Logging\\LoggerExtendedInterface: removed',
        'KaririCode\\Contract\\Logging\\LoggingManager: removed',
        'KaririCode\\Contract\\Logging\\Structural\\ContextAware: removed',
        'KaririCode\\Contract\\Logging\\Structural\\FormatterAware: removed',
        'KaririCode\\Contract\\Logging\\Structural\\HandlerAware: removed',
        'KaririCode\\Contract\\Logging\\Structural\\LoggerAware: removed',
        'KaririCode\\Contract\\Logging\\Structural\\ProcessorAware: removed',
        'KaririCode\\Contract\\Processor\\Attribute\\BaseProcessorAttribute: removed',
        'KaririCode\\Contract\\Processor\\Attribute\\CustomizableMessageAttribute: removed',
        'KaririCode\\Contract\\Processor\\Attribute\\ProcessableAttribute: removed',
        'KaririCode\\Contract\\Processor\\ProcessingResult: removed',
        'KaririCode\\Contract\\Processor\\ValidatableProcessor: removed',
    ];

    /**
     * @return iterable<string, array{string}>
     */
    public static function releases(): iterable
    {
        foreach (array_keys(self::RELEASES) as $version) {
            yield $version => [$version];
        }
    }

    #[Test]
    #[DataProvider('releases')]
    public function onlyTheAuthorizedMajorVersionChangesArePresent(string $version): void
    {
        $differences = self::differences(self::baseline($version), self::currentTypes());

        self::assertSame([...self::REMOVED_DI_CONTRACTS, ...self::COLLECTION_CHANGES, ...self::RETIRED_CONTRACTS], $differences, implode("\n", $differences));
    }

    #[Test]
    public function aRenamedQueryKeepsTheSignatureOfItsPredecessor(): void
    {
        $namespace = 'KaririCode\\Contract\\DataStructure\\Structural\\';
        $renamed = [
            ['Collection', 'getItems', 'items'],
            ['BPlusTreeCollection', 'getMinimum', 'minimum'],
            ['BPlusTreeCollection', 'getMaximum', 'maximum'],
        ];
        $before = self::baseline('2.16.1');
        $after = self::currentTypes();

        foreach ($renamed as [$type, $old, $new]) {
            self::assertSame($before[$namespace . $type]['methods'][$old], $after[$namespace . $type]['methods'][$new], $type . '::' . $new);
        }

        $order = $after[$namespace . 'BPlusTreeCollection']['properties']['order'];
        self::assertSame($before[$namespace . 'BPlusTreeCollection']['methods']['getOrder']['return'], $order['type']);
        self::assertSame(['get'], $order['hooks'], 'read-only: the property has no set hook');
    }

    #[Test]
    public function aSupertypeMayBeAddedOnlyWhenItBringsNoMember(): void
    {
        $type = 'KaririCode\\Contract\\Resilience\\CallNotPermittedException';
        $baseline = self::baseline('2.10.0');

        self::assertSame([], self::differences([$type => $baseline[$type]], self::currentTypes()), 'Exception\\Runtime adds no member');

        $narrowed = $baseline[$type];
        self::assertIsArray($narrowed);
        $narrowed['interfaces'] = ['Stringable'];

        self::assertNotSame([], self::differences([$type => $narrowed], self::currentTypes()), 'gaining Throwable would add getMessage() and the rest');
    }

    #[Test]
    #[DataProvider('releases')]
    public function theFixtureIsTheSnapshotOfItsRelease(string $version): void
    {
        $fixture = self::fixture($version);

        self::assertSame('kariricode/contract', $fixture['package']);
        self::assertSame($version, $fixture['version']);
        self::assertSame(self::RELEASES[$version]['reference'], $fixture['reference']);
        self::assertIsArray($fixture['types']);
        self::assertCount(self::RELEASES[$version]['types'], $fixture['types']);
    }

    #[Test]
    public function anyDifferenceInAnInheritedTypeIsReported(): void
    {
        $baseline = self::baseline('2.8.6');
        self::assertIsArray($baseline['KaririCode\\Contract\\Processor\\Processor']);
        self::assertIsArray($baseline['KaririCode\\Contract\\DataStructure\\Structural\\Collection']);

        $baseline['KaririCode\\Contract\\Processor\\Processor']['methods']['process']['return'] = 'string';
        unset($baseline['KaririCode\\Contract\\DataStructure\\Structural\\Collection']['methods']['addAll']);
        $baseline['KaririCode\\Contract\\Removed\\Type'] = ['kind' => 'interface'];

        self::assertSame(
            [
                ...self::REMOVED_DI_CONTRACTS,
                ...array_slice(self::COLLECTION_CHANGES, 0, 7),
                'KaririCode\\Contract\\DataStructure\\Structural\\Collection.methods.addAll: added to an inherited type',
                self::COLLECTION_CHANGES[7],
                ...array_slice(self::RETIRED_CONTRACTS, 0, -1),
                'KaririCode\\Contract\\Processor\\Processor.methods.process.return: "string" -> "mixed"',
                self::RETIRED_CONTRACTS[20],
                'KaririCode\\Contract\\Removed\\Type: removed',
            ],
            self::differences($baseline, self::currentTypes()),
        );
    }

    /**
     * @param array<string, mixed> $expected
     * @param array<string, mixed> $actual
     *
     * @return list<string>
     */
    private static function differences(array $expected, array $actual): array
    {
        $differences = [];

        foreach ($expected as $type => $record) {
            if (!array_key_exists($type, $actual)) {
                $differences[] = $type . ': removed';

                continue;
            }

            self::compare($type, $record, $actual[$type], $differences);
        }

        return $differences;
    }

    /**
     * @param list<string> $differences
     */
    private static function compare(string $path, mixed $expected, mixed $actual, array &$differences): void
    {
        if (str_ends_with($path, '.interfaces') && is_array($expected) && is_array($actual)) {
            self::compareSupertypes($path, $expected, $actual, $differences);

            return;
        }

        if (!is_array($expected) || !is_array($actual)) {
            if ($expected !== $actual) {
                $differences[] = sprintf('%s: %s -> %s', $path, self::show($expected), self::show($actual));
            }

            return;
        }

        foreach ($expected as $key => $value) {
            if (!array_key_exists($key, $actual)) {
                $differences[] = sprintf('%s.%s: removed', $path, $key);

                continue;
            }

            self::compare($path . '.' . $key, $value, $actual[$key], $differences);
        }

        foreach (array_keys(array_diff_key($actual, $expected)) as $key) {
            $differences[] = sprintf('%s.%s: added to an inherited type', $path, $key);
        }
    }

    private static function show(mixed $value): string
    {
        return json_encode($value, JSON_UNESCAPED_SLASHES | JSON_THROW_ON_ERROR);
    }

    /**
     * @return array<string, mixed>
     */
    private static function baseline(string $version): array
    {
        $types = self::fixture($version)['types'];
        self::assertIsArray($types);

        return $types;
    }

    /**
     * @return array<string, mixed>
     */
    private static function fixture(string $version): array
    {
        $json = file_get_contents(__DIR__ . '/fixtures/' . $version . '.json');
        self::assertIsString($json);

        $fixture = json_decode($json, true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($fixture);

        return $fixture;
    }

    /**
     * @return array<string, mixed>
     */
    private static function currentTypes(): array
    {
        return ApiSnapshot::capture(dirname(__DIR__, 3) . '/src')['types'];
    }

    /**
     * A type may gain a supertype only when the supertype brings no member the
     * type did not already have (a marker such as Exception\Runtime); losing
     * one is always a break.
     *
     * @param array<array-key, mixed> $expected
     * @param array<array-key, mixed> $actual
     * @param list<string>            $differences
     */
    private static function compareSupertypes(string $path, array $expected, array $actual, array &$differences): void
    {
        $before = array_values(array_filter($expected, 'is_string'));
        $after = array_values(array_filter($actual, 'is_string'));

        foreach (array_diff($before, $after) as $removed) {
            $differences[] = sprintf('%s: %s removed', $path, $removed);
        }

        $known = [];
        foreach ($before as $name) {
            if (interface_exists($name)) {
                $known = [...$known, ...self::memberNames($name)];
            }
        }

        foreach (array_diff($after, $before) as $added) {
            if (!interface_exists($added) || array_diff(self::memberNames($added), $known) !== []) {
                $differences[] = sprintf('%s: %s added with new members', $path, $added);
            }
        }
    }

    /**
     * @param class-string $interface
     *
     * @return list<string>
     */
    private static function memberNames(string $interface): array
    {
        $type = new \ReflectionClass($interface);

        return [
            ...array_map(static fn(\ReflectionMethod $method): string => $method->getName() . '()', $type->getMethods()),
            ...array_map(static fn(\ReflectionProperty $property): string => '$' . $property->getName(), $type->getProperties()),
        ];
    }
}
