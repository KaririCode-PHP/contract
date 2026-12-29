<?php

declare(strict_types=1);

namespace KaririCode\Contract\Tests\Conformance;

use JsonSerializable;
use KaririCode\Contract\Tests\Conformance\Compatibility\ApiSnapshot;
use PHPUnit\Framework\Attributes\Test;
use PHPUnit\Framework\TestCase;
use ReflectionClass;
use ReflectionMethod;

/**
 * ARFA 1.3 and KaririCode Specification conformance of kariricode/contract,
 * the rules of §29.2 as of Specification 4.8.0.
 *
 * Every rule runs over the whole src/ tree and must find exactly the
 * deviations named in INHERITED_DEVIATIONS: code frozen since 2.8.6 by the
 * 2.x compatibility promise (ADR-002), each one a 3.0.0 item of
 * docs/quality/QD-V40-COMPLIANCE.md. A new violation anywhere fails, and so
 * does a listed deviation that no longer exists. The namespaces added since
 * 2.9.0 have no exceptions, and the 2.10.0 resilience ports must document
 * the E-005 criteria. All public types document C1–C5. TestNamesTest checks how the tests are named (§19.8).
 */
final class ArfaConformanceTest extends TestCase
{
    private const string SOURCE = __DIR__ . '/../../src';

    private const string ROOT = __DIR__ . '/../..';

    private const array NEW_NAMESPACES = [
        'KaririCode\\Contract\\Async\\',
        'KaririCode\\Contract\\Configuration\\',
        'KaririCode\\Contract\\Context\\',
        'KaririCode\\Contract\\Environment\\',
        'KaririCode\\Contract\\ErrorHandling\\',
        'KaririCode\\Contract\\Exception\\',
        'KaririCode\\Contract\\Inspection\\',
        'KaririCode\\Contract\\Resilience\\',
        'KaririCode\\Contract\\Result\\',
        'KaririCode\\Contract\\Security\\',
    ];

    private const array NEW_TYPES = [
        'KaririCode\\Contract\\Async\\Promise',
        'KaririCode\\Contract\\Async\\PromiseFactory',
        'KaririCode\\Contract\\Configuration\\ConfigProvider',
        'KaririCode\\Contract\\Configuration\\ValueProcessor',
        'KaririCode\\Contract\\Context\\ContextStorage',
        'KaririCode\\Contract\\DI\\BindableContainer',
        'KaririCode\\Contract\\DI\\ServiceProvider',
        'KaririCode\\Contract\\Environment\\EnvironmentResolver',
        'KaririCode\\Contract\\ErrorHandling\\ErrorHandler',
        'KaririCode\\Contract\\ErrorHandling\\Incident',
        'KaririCode\\Contract\\Exception\\ClientSafe',
        'KaririCode\\Contract\\Exception\\Configuration',
        'KaririCode\\Contract\\Exception\\Conflict',
        'KaririCode\\Contract\\Exception\\ContainerFailure',
        'KaririCode\\Contract\\Exception\\DeadlineExceeded',
        'KaririCode\\Contract\\Exception\\ExceptionInterface',
        'KaririCode\\Contract\\Exception\\NotFound',
        'KaririCode\\Contract\\Exception\\PermissionDenied',
        'KaririCode\\Contract\\Exception\\Protocol',
        'KaririCode\\Contract\\Exception\\ResourceExhausted',
        'KaririCode\\Contract\\Exception\\Runtime',
        'KaririCode\\Contract\\Exception\\Unauthenticated',
        'KaririCode\\Contract\\Exception\\Validation',
        'KaririCode\\Contract\\Inspection\\PropertyAttributeHandler',
        'KaririCode\\Contract\\Inspection\\PropertyChangeApplier',
        'KaririCode\\Contract\\Inspection\\PropertyInspector',
        'KaririCode\\Contract\\Resilience\\CallNotPermittedException',
        'KaririCode\\Contract\\Resilience\\CallPermit',
        'KaririCode\\Contract\\Resilience\\CircuitBreaker',
        'KaririCode\\Contract\\Resilience\\ManualCircuitBreaker',
        'KaririCode\\Contract\\Resilience\\RateLimitDecision',
        'KaririCode\\Contract\\Resilience\\RateLimiter',
        'KaririCode\\Contract\\Resilience\\RetryPolicy',
        'KaririCode\\Contract\\Result\\SanitizationResult',
        'KaririCode\\Contract\\Result\\TransformationResult',
        'KaririCode\\Contract\\Result\\ValidationError',
        'KaririCode\\Contract\\Result\\ValidationResult',
        'KaririCode\\Contract\\Security\\Identity',
        'KaririCode\\Contract\\SerializableData',
    ];

    /** Errata E-035: sanctioned root contracts keep the Interface suffix. */
    private const array SANCTIONED_ROOTS = [
        \KaririCode\Contract\Exception\ExceptionInterface::class,
    ];

    /** Specification 4.8.0 §18: the names that ask a question. */
    private const string QUESTION = '/^(?:is|has|can|should|was|needs)[A-Z]/';

    private const array EXCEPTION_FAMILIES = [
        \KaririCode\Contract\Exception\Configuration::class,
        \KaririCode\Contract\Exception\ContainerFailure::class,
        \KaririCode\Contract\Exception\NotFound::class,
        \KaririCode\Contract\Exception\PermissionDenied::class,
        \KaririCode\Contract\Exception\Protocol::class,
        \KaririCode\Contract\Exception\Runtime::class,
        \KaririCode\Contract\Exception\Unauthenticated::class,
        \KaririCode\Contract\Exception\Validation::class,
    ];

    /** Subfamilies of Runtime (ADR-011) and the only members each one adds. */
    private const array RUNTIME_SUBFAMILIES = [
        \KaririCode\Contract\Exception\Conflict::class => [],
        \KaririCode\Contract\Exception\DeadlineExceeded::class => [],
        \KaririCode\Contract\Exception\ResourceExhausted::class => ['$retryAfterSeconds'],
        \KaririCode\Contract\Resilience\CallNotPermittedException::class => ['$retryAfterSeconds'],
    ];

    /** Types added since 2.10.0 checked for synchronous signatures. */
    private const array SYNCHRONOUS_TYPES = [
        \KaririCode\Contract\Context\ContextStorage::class,
        \KaririCode\Contract\DI\BindableContainer::class,
        \KaririCode\Contract\DI\ServiceProvider::class,
        \KaririCode\Contract\Exception\Configuration::class,
        \KaririCode\Contract\Exception\ContainerFailure::class,
        \KaririCode\Contract\Exception\ExceptionInterface::class,
        \KaririCode\Contract\Exception\NotFound::class,
        \KaririCode\Contract\Exception\Protocol::class,
        \KaririCode\Contract\Exception\Runtime::class,
        \KaririCode\Contract\Exception\Validation::class,
        \KaririCode\Contract\Resilience\CallNotPermittedException::class,
        \KaririCode\Contract\Security\Identity::class,
        \KaririCode\Contract\SerializableData::class,
        \KaririCode\Contract\Resilience\CallPermit::class,
        \KaririCode\Contract\Resilience\ManualCircuitBreaker::class,
        \KaririCode\Contract\Resilience\RateLimitDecision::class,
        \KaririCode\Contract\Resilience\RateLimiter::class,
        \KaririCode\Contract\Resilience\RetryPolicy::class,
        \KaririCode\Contract\Inspection\PropertyAttributeHandler::class,
        \KaririCode\Contract\Inspection\PropertyChangeApplier::class,
        \KaririCode\Contract\Inspection\PropertyInspector::class,
        \KaririCode\Contract\Result\SanitizationResult::class,
        \KaririCode\Contract\Result\TransformationResult::class,
        \KaririCode\Contract\Result\ValidationError::class,
        \KaririCode\Contract\Result\ValidationResult::class,
        \KaririCode\Contract\Exception\ClientSafe::class,
        \KaririCode\Contract\Exception\Conflict::class,
        \KaririCode\Contract\Exception\DeadlineExceeded::class,
        \KaririCode\Contract\Exception\PermissionDenied::class,
        \KaririCode\Contract\Exception\ResourceExhausted::class,
        \KaririCode\Contract\Exception\Unauthenticated::class,
        \KaririCode\Contract\ErrorHandling\ErrorHandler::class,
        \KaririCode\Contract\ErrorHandling\Incident::class,
        \KaririCode\Contract\Async\Promise::class,
        \KaririCode\Contract\Async\PromiseFactory::class,
    ];

    private const array INHERITED_DEVIATIONS = [
        'not-an-interface' => [
            'KaririCode\\Contract\\Processor\\Attribute\\BaseProcessorAttribute',
        ],
        // LoggerExtendedInterface is deprecated in 2.17.0 and renamed
        // ExtendedLogger in 3.0.0 (Specification 4.8.0, E-088; ADR-014).
        'forbidden-name' => [
            'KaririCode\\Contract\\Logging\\LoggerExtendedInterface',
            'KaririCode\\Contract\\Logging\\LoggingManager',
        ],
        'zero-argument-getter' => [
            'KaririCode\\Contract\\DI\\Definition::getConcrete',
            'KaririCode\\Contract\\DI\\Definition::getParameters',
            'KaririCode\\Contract\\DI\\Definition::getTags',
            'KaririCode\\Contract\\DataStructure\\Behavioral\\IterableCollection::getIterator',
            'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection::getMaximum',
            'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection::getMinimum',
            'KaririCode\\Contract\\DataStructure\\Structural\\BPlusTreeCollection::getOrder',
            'KaririCode\\Contract\\DataStructure\\Structural\\Collection::getItems',
            'KaririCode\\Contract\\Logging\\Behavioral\\Configurable::getConfig',
            'KaririCode\\Contract\\Logging\\LogLevel::getColor',
            'KaririCode\\Contract\\Logging\\LogLevel::getLevel',
            'KaririCode\\Contract\\Logging\\LogLevel::getValue',
            'KaririCode\\Contract\\Logging\\Logger::getName',
            'KaririCode\\Contract\\Logging\\LoggerExtendedInterface::getName',
            'KaririCode\\Contract\\Logging\\LoggingManager::getName',
            'KaririCode\\Contract\\Logging\\Structural\\ContextAware::getContext',
            'KaririCode\\Contract\\Logging\\Structural\\FormatterAware::getFormatter',
            'KaririCode\\Contract\\Logging\\Structural\\HandlerAware::getHandlers',
            'KaririCode\\Contract\\Logging\\Structural\\ProcessorAware::getProcessors',
            'KaririCode\\Contract\\Processor\\Attribute\\BaseProcessorAttribute::getProcessors',
            'KaririCode\\Contract\\Processor\\Attribute\\ProcessableAttribute::getProcessors',
            'KaririCode\\Contract\\Processor\\ProcessingResult::getErrors',
            'KaririCode\\Contract\\Processor\\ProcessingResult::getProcessedData',
            'KaririCode\\Contract\\Processor\\ValidatableProcessor::getErrorKey',
        ],
        'serializes-itself' => [
            'KaririCode\\Contract\\Processor\\ProcessingResult::toArray',
        ],
        // 2.17.0 named the file of LoggerExtendedInterface after it, so
        // PSR-4 loads the deprecated name until 3.0.0 renames it.
        'file-not-named-after-type' => [],
        'untyped-constant' => [],
        // Specification 4.8.0 §18 (E-089): none, inherited code included.
        'contradicting-name' => [],
    ];

    #[Test]
    public function onlyInterfacesAreDeclared(): void
    {
        $found = [];

        foreach (self::types() as $type) {
            if (!$type->isInterface()) {
                $found[] = $type->getName();
            }
        }

        self::assertDeviations('not-an-interface', $found);
    }

    #[Test]
    public function namesCarryNoInterfaceSuffixNorVagueNoun(): void
    {
        $found = [];

        foreach (self::types() as $type) {
            if (in_array($type->getName(), self::SANCTIONED_ROOTS, true)) {
                continue;
            }

            if (preg_match('/Interface$|(?:Manager|Helper|Utils?)(?=[A-Z]|$)/', $type->getShortName()) === 1) {
                $found[] = $type->getName();
            }
        }

        self::assertDeviations('forbidden-name', $found);
    }

    #[Test]
    public function noGetterWithoutParameters(): void
    {
        $found = [];

        foreach (self::ownMethods() as $name => $method) {
            if (preg_match('/^get(?:[A-Z_]|$)/', $method->getName()) === 1 && $method->getNumberOfParameters() === 0) {
                $found[] = $name;
            }
        }

        self::assertDeviations('zero-argument-getter', $found);
    }

    /**
     * Specification 4.8.0 §18 (E-089): a name must not promise what its
     * declaration does not give. A question (`isX()`, `hasX()`, `canX()`,
     * `shouldX()`, `wasX()`, `needsX()`) returns `bool`; a `getX()` or a
     * conversion (`toX()`, `asX()`) returns something; a `setX()` returns
     * nothing, the instance or its own type; a property named as a boolean
     * holds one. No vendor interface or protocol imposes a name here, so
     * the rule has no recorded exemption.
     */
    #[Test]
    public function namesDoNotContradictTheirDeclarations(): void
    {
        $found = [];

        foreach (self::ownMethods() as $name => $method) {
            $returns = (string) $method->getReturnType();
            $own = $method->getDeclaringClass()->getName();

            $contradicts = match (true) {
                preg_match(self::QUESTION, $method->getName()) === 1 => $returns !== 'bool',
                preg_match('/^(?:get|to|as)[A-Z]/', $method->getName()) === 1 => in_array($returns, ['', 'void', 'never'], true),
                preg_match('/^set[A-Z]/', $method->getName()) === 1 => !in_array($returns, ['void', 'self', 'static', $own], true),
                default => false,
            };

            if ($contradicts) {
                $found[] = $name;
            }
        }

        foreach (self::types() as $type) {
            foreach ($type->getProperties() as $property) {
                if ($property->getDeclaringClass()->getName() === $type->getName()
                    && preg_match(self::QUESTION, $property->getName()) === 1
                    && (string) $property->getType() !== 'bool') {
                    $found[] = $type->getName() . '::$' . $property->getName();
                }
            }
        }

        self::assertDeviations('contradicting-name', $found);
    }

    #[Test]
    public function noTypeSerializesItself(): void
    {
        $found = [];

        foreach (self::ownMethods() as $name => $method) {
            if (in_array(strtolower($method->getName()), ['toarray', 'jsonserialize'], true)) {
                $found[] = $name;
            }
        }

        foreach (self::types() as $type) {
            if ($type->implementsInterface(JsonSerializable::class)) {
                $found[] = $type->getName();
            }
        }

        self::assertDeviations('serializes-itself', $found);
    }

    #[Test]
    public function eachFileDeclaresOneTypeNamedAfterIt(): void
    {
        $found = [];

        foreach (ApiSnapshot::capture(self::SOURCE)['files'] as $file => $types) {
            if (count($types) !== 1 || self::shortName($types[0]) !== basename($file, '.php')) {
                $found[] = $file;
            }
        }

        self::assertDeviations('file-not-named-after-type', $found);
    }

    #[Test]
    public function classConstantsAreTyped(): void
    {
        $found = [];

        foreach (self::types() as $type) {
            foreach ($type->getReflectionConstants() as $constant) {
                if ($constant->getDeclaringClass()->getName() === $type->getName() && !$constant->isEnumCase() && !$constant->hasType()) {
                    $found[] = $type->getName() . '::' . $constant->getName();
                }
            }
        }

        self::assertDeviations('untyped-constant', $found);
    }

    #[Test]
    public function readonlyTypesDeclareNoPropertyHooksPerErrataE013(): void
    {
        $found = [];

        foreach (self::types() as $type) {
            foreach ($type->getProperties() as $property) {
                if (($type->isReadOnly() || $property->isReadOnly()) && $property->hasHooks()) {
                    $found[] = $type->getName() . '::$' . $property->getName();
                }
            }
        }

        self::assertSame([], $found);
    }

    #[Test]
    public function docblocksCarryNoAuthorshipTags(): void
    {
        $found = [];

        foreach (array_keys(ApiSnapshot::capture(self::SOURCE)['files']) as $file) {
            $tokens = token_get_all((string) file_get_contents(self::SOURCE . '/' . $file));

            foreach ($tokens as $token) {
                if (is_array($token) && $token[0] === T_DOC_COMMENT && preg_match('/@(?:package|author|license|copyright|version)\b/', $token[1]) === 1) {
                    $found[] = $file;

                    break;
                }
            }
        }

        self::assertSame([], $found);
    }

    #[Test]
    public function theRuntimeRequiresNothingButPhp(): void
    {
        $composer = json_decode((string) file_get_contents(self::ROOT . '/composer.json'), true, 512, JSON_THROW_ON_ERROR);
        self::assertIsArray($composer);

        self::assertSame(['php' => '^8.4'], $composer['require']);
        self::assertIsArray($composer['extra']['kariricode'] ?? null);
        self::assertSame(['arfa' => ['version' => '1.3', 'level' => 1]], array_intersect_key($composer['extra']['kariricode'], ['arfa' => true]));
    }

    #[Test]
    public function theNewNamespacesAreCheckedAndHaveNoExceptions(): void
    {
        $scanned = array_map(static fn(ReflectionClass $type): string => $type->getName(), self::types());

        foreach (self::NEW_TYPES as $type) {
            self::assertContains($type, $scanned);
        }

        $excepted = [];

        foreach (self::INHERITED_DEVIATIONS as $entries) {
            foreach ($entries as $entry) {
                foreach (self::NEW_NAMESPACES as $namespace) {
                    $directory = str_replace('\\', '/', substr($namespace, strlen('KaririCode\\Contract\\')));

                    if (str_starts_with($entry, $namespace) || str_starts_with($entry, $directory)) {
                        $excepted[] = $entry;
                    }
                }
            }
        }

        self::assertSame([], $excepted);
    }

    #[Test]
    public function everyPublicTypeDocumentsTheFiveCriteria(): void
    {
        $missing = [];

        foreach (self::types() as $type) {
            $port = $type->getName();
            $docblock = (string) $type->getDocComment();
            $criteria = [
                'preconditions (C2)' => 'Preconditions:',
                'thread-safety (C2)' => 'Thread-safety:',
                'side effects (C3)' => 'Side effects:',
                'example (C4)' => 'Example',
                'references (C5)' => 'References:',
            ];

            foreach ($criteria as $criterion => $marker) {
                if (!str_contains($docblock, $marker)) {
                    $missing[] = $port . ': ' . $criterion;
                }
            }

            if (preg_match('/@see\s+https:\/\//', $docblock) !== 1) {
                $missing[] = $port . ': @see link (C5)';
            }
        }

        self::assertSame([], $missing);
    }

    #[Test]
    public function everyPublicTypeProvidesAnExecutableExample(): void
    {
        $missing = [];

        foreach (self::types() as $type) {
            $docblock = (string) $type->getDocComment();

            if (preg_match('/Runnable example[^:]*:\s*\*\s*\* ```php\R(.*?)\R \* ```/s', $docblock, $matches) !== 1
                || !str_contains($matches[1], 'assert(')
                || str_contains($matches[1], '// illustrative')) {
                $missing[] = $type->getName();
            }
        }

        self::assertSame([], $missing);
    }

    #[Test]
    public function theExceptionFamiliesAreMemberFreeMarkersUnderOneRoot(): void
    {
        $root = new ReflectionClass(\KaririCode\Contract\Exception\ExceptionInterface::class);
        self::assertTrue($root->isSubclassOf(\Throwable::class));
        self::assertSame([], self::ownMembers($root));

        foreach (self::EXCEPTION_FAMILIES as $family) {
            $type = new ReflectionClass($family);

            self::assertTrue($type->isInterface(), $family);
            self::assertSame([$root->getName()], array_values(array_diff($type->getInterfaceNames(), $root->getInterfaceNames())), $family . ' extends the root directly');
            self::assertSame([], self::ownMembers($type), $family);
        }

        self::assertTrue((new ReflectionClass(\KaririCode\Contract\Resilience\CallNotPermittedException::class))->isSubclassOf(\KaririCode\Contract\Exception\Runtime::class));
    }

    #[Test]
    public function theSubfamiliesOfRuntimeExtendItDirectlyAndAddAtMostTheirDelay(): void
    {
        $runtime = new ReflectionClass(\KaririCode\Contract\Exception\Runtime::class);

        foreach (self::RUNTIME_SUBFAMILIES as $subfamily => $members) {
            $type = new ReflectionClass($subfamily);

            self::assertTrue($type->isInterface(), $subfamily);
            self::assertSame([$runtime->getName()], array_values(array_diff($type->getInterfaceNames(), $runtime->getInterfaceNames())), $subfamily . ' extends Runtime directly');
            self::assertSame($members, self::ownMembers($type), $subfamily);
        }
    }

    #[Test]
    public function clientSafeAddsTheCallersTextAndNamesNoFamily(): void
    {
        $type = new ReflectionClass(\KaririCode\Contract\Exception\ClientSafe::class);
        $root = new ReflectionClass(\KaririCode\Contract\Exception\ExceptionInterface::class);

        self::assertSame([$root->getName()], array_values(array_diff($type->getInterfaceNames(), $root->getInterfaceNames())));
        self::assertSame(['clientMessage()'], self::ownMembers($type));
        self::assertSame('string', (string) $type->getMethod('clientMessage')->getReturnType());
        self::assertSame(0, $type->getMethod('clientMessage')->getNumberOfParameters());
    }

    #[Test]
    public function theInheritedDiContractsAreDeprecatedForRemovalIn300(): void
    {
        $deprecated = [];

        foreach (self::types() as $type) {
            if (str_starts_with($type->getName(), 'KaririCode\\Contract\\DI\\') && in_array($type->getShortName(), ['Compiler', 'Container', 'Definition', 'Provider'], true)) {
                self::assertStringContainsString('@deprecated 2.11.0 Removed in 3.0.0', (string) $type->getDocComment(), $type->getName());
                $deprecated[] = $type->getShortName();
            }
        }

        sort($deprecated);
        self::assertSame(['Compiler', 'Container', 'Definition', 'Provider'], $deprecated);
    }

    /**
     * Specification 4.8.0 (E-088) holds this package to the rule without
     * suffix too: the name is deprecated in a minor release and retired in
     * the next major (§32.3, ADR-015). The file is named after the type, so
     * the deprecated name keeps loading until then.
     */
    #[Test]
    public function theSuffixedLoggerIsDeprecatedForRetirementIn300(): void
    {
        $type = new ReflectionClass(\KaririCode\Contract\Logging\LoggerExtendedInterface::class);

        self::assertStringContainsString('@deprecated 2.17.0 Use ChannelConfig and LoggerFactory; removed in Contract 3.0', (string) $type->getDocComment());
        self::assertSame(realpath(self::SOURCE . '/Logging/LoggerExtendedInterface.php'), $type->getFileName());
    }

    #[Test]
    public function legacyTypeDeprecationsDeclareTheirReplacement(): void
    {
        $deprecations = [
            \KaririCode\Contract\Logging\Behavioral\Configurable::class => 'ChannelConfig, ConfiguratorBridge and ConfigProvider',
            \KaririCode\Contract\Logging\Behavioral\Loggable::class => 'PSR-3 LoggerInterface',
            \KaririCode\Contract\Logging\Behavioral\LoggerConfigurable::class => 'ChannelConfig, ConfiguratorBridge and ConfigProvider',
            \KaririCode\Contract\Logging\LogFormatter::class => 'Logging-owned Formatter and LogEntry',
            \KaririCode\Contract\Logging\LogHandler::class => 'Logging-owned Handler and LogEntry',
            \KaririCode\Contract\Logging\LogLevel::class => 'Logging-owned LogLevel enum',
            \KaririCode\Contract\Logging\LogProcessor::class => 'Logging-owned Processor and LogEntry',
            \KaririCode\Contract\Logging\LogRotator::class => 'RotatingFileHandler and RotationPolicy',
            \KaririCode\Contract\Logging\Logger::class => 'PSR-3 LoggerInterface',
            \KaririCode\Contract\Logging\LoggingManager::class => 'ChannelRegistry and LoggerFactory',
            \KaririCode\Contract\Logging\Structural\ContextAware::class => 'PSR-3 context argument or immutable LogEntry',
            \KaririCode\Contract\Logging\Structural\FormatterAware::class => 'constructor-injected logging-owned Formatter',
            \KaririCode\Contract\Logging\Structural\HandlerAware::class => 'immutable ChannelConfig and logging-owned Handler',
            \KaririCode\Contract\Logging\Structural\LoggerAware::class => 'constructor-injected PSR-3 LoggerInterface',
            \KaririCode\Contract\Logging\Structural\ProcessorAware::class => 'immutable ChannelConfig and logging-owned Processor',
            \KaririCode\Contract\Processor\Attribute\BaseProcessorAttribute::class => 'component-owned readonly Validate, Sanitize or Transform attributes',
            \KaririCode\Contract\Processor\Attribute\CustomizableMessageAttribute::class => 'component-owned MessageResolver and validation error codes',
            \KaririCode\Contract\Processor\Attribute\ProcessableAttribute::class => 'component-owned readonly Validate, Sanitize or Transform attributes',
            \KaririCode\Contract\Processor\ProcessingResult::class => 'immutable Contract Result interfaces',
            \KaririCode\Contract\Processor\ValidatableProcessor::class => 'Processor and Validator Integration ValidationProcessor',
        ];

        foreach ($deprecations as $type => $replacement) {
            self::assertStringContainsString(
                '@deprecated 2.18.0 Use ' . $replacement . '; removed in Contract 3.0.',
                (string) (new ReflectionClass($type))->getDocComment(),
            );
        }
    }

    #[Test]
    public function collectionGettersDeclareTheNextMajorMigration(): void
    {
        $collection = \KaririCode\Contract\DataStructure\Structural\Collection::class;
        $tree = \KaririCode\Contract\DataStructure\Structural\BPlusTreeCollection::class;
        $deprecations = [
            [$collection, 'getItems', 'Use items()'],
            [$tree, 'getMinimum', 'Use minimum()'],
            [$tree, 'getMaximum', 'Use maximum()'],
            [$tree, 'getOrder', 'Use the read-only $order property'],
        ];

        foreach ($deprecations as [$type, $method, $replacement]) {
            $reflection = new ReflectionMethod($type, $method);

            self::assertStringContainsString(
                '@deprecated 2.18.0 ' . $replacement . ' in Contract 3.0.',
                (string) $reflection->getDocComment(),
            );
        }
    }

    #[Test]
    public function composerDeclaresTheSpecificationArfaAndAsvsLevels(): void
    {
        /** @var array{extra?: array{kariricode?: array{spec?: string, arfa?: array{version?: string, level?: int}, asvs?: array{version?: string, level?: int}}, arfa?: mixed, asvs?: mixed}} $composer */
        $composer = json_decode((string) file_get_contents(dirname(__DIR__, 2) . '/composer.json'), true, 512, JSON_THROW_ON_ERROR);

        // Errata E-044: the declarations live in extra.kariricode, as in the
        // other KaririCode packages; none may remain directly under extra.
        self::assertSame('4.11.0', $composer['extra']['kariricode']['spec'] ?? null, 'the Specification this revision is held to');
        self::assertSame('1.3', $composer['extra']['kariricode']['arfa']['version'] ?? null, 'Spec V4.3.3 §29.3 G4, E-044: kariricode.arfa.version');
        self::assertSame(1, $composer['extra']['kariricode']['arfa']['level'] ?? null, 'G4: kariricode.arfa.level');
        self::assertSame('5.0', $composer['extra']['kariricode']['asvs']['version'] ?? null, 'G4: kariricode.asvs.version');
        self::assertContains($composer['extra']['kariricode']['asvs']['level'] ?? null, [1, 2, 3], 'G4: kariricode.asvs.level');
        self::assertArrayNotHasKey('arfa', $composer['extra'] ?? [], 'E-044: no extra.arfa beside extra.kariricode.arfa');
        self::assertArrayNotHasKey('asvs', $composer['extra'] ?? [], 'E-044: no extra.asvs beside extra.kariricode.asvs');
    }

    /**
     * The ports a level-1 consumer uses are synchronous. Async\ is the one
     * exception: it holds the promise port of ARFA 1.3's Reactive level,
     * which a level-1 port never names (ADR-013); the package itself still
     * declares level 1, since it runs nothing.
     */
    #[Test]
    public function theTypesAddedSince210AreSynchronousInterfaces(): void
    {
        $found = [];

        foreach (self::SYNCHRONOUS_TYPES as $port) {
            $type = new ReflectionClass($port);
            self::assertTrue($type->isInterface(), $port);

            if (str_starts_with($port, 'KaririCode\\Contract\\Async\\')) {
                continue;
            }

            foreach ($type->getMethods() as $method) {
                $signature = (string) $method->getReturnType() . ' ' . implode(' ', array_map(
                    static fn(\ReflectionParameter $parameter): string => (string) $parameter->getType(),
                    $method->getParameters(),
                ));

                if (preg_match('/Promise|Deferred|Awaitable|Fiber|Generator/', $signature) === 1) {
                    $found[] = $port . '::' . $method->getName();
                }
            }
        }

        self::assertSame([], $found);
    }

    #[Test]
    public function staticAnalysisRunsWithoutBaselines(): void
    {
        // Spec 4.5.0 §29.1: PHPStan at level max and Psalm at error level 1, with no
        // baseline. The inherited deviations Psalm still reports are suppressed by
        // issue and file in psalm.xml, each with its reason (ADR-002).
        foreach (['phpstan-baseline.neon', 'psalm-baseline.xml', 'psalm-strict.xml'] as $removed) {
            self::assertFileDoesNotExist(self::ROOT . '/' . $removed);
        }

        $phpstan = (string) file_get_contents(self::ROOT . '/phpstan.neon');
        $psalm = (string) file_get_contents(self::ROOT . '/psalm.xml');

        self::assertStringContainsString('level: max', $phpstan);
        self::assertStringNotContainsString('baseline', $phpstan);
        self::assertStringContainsString('errorLevel="1"', $psalm);
        self::assertStringNotContainsString('errorBaseline', $psalm);
    }

    #[Test]
    public function everyTypeCarriesExactlyOneTier(): void
    {
        $wrong = [];

        foreach (self::types() as $type) {
            preg_match_all('/@(api|experimental|internal)\b/', (string) $type->getDocComment(), $tiers);

            if (count($tiers[1]) !== 1) {
                $wrong[] = $type->getName() . ': ' . (implode(', ', $tiers[1]) ?: 'no tier');
            }
        }

        self::assertSame([], $wrong, 'Spec 4.5.0 §32.3: @api, @experimental or @internal, exactly one (ADR-009)');
    }

    /**
     * @param list<string> $found
     */
    private static function assertDeviations(string $rule, array $found): void
    {
        $expected = self::INHERITED_DEVIATIONS[$rule];
        sort($expected);
        sort($found);

        self::assertSame($expected, $found, sprintf('Rule "%s": deviations must match the inherited list exactly.', $rule));
    }

    /**
     * @return list<ReflectionClass<object>>
     */
    private static function types(): array
    {
        return array_map(
            static fn(string $name): ReflectionClass => new ReflectionClass($name),
            array_keys(ApiSnapshot::capture(self::SOURCE)['types']),
        );
    }

    /**
     * @return array<string, ReflectionMethod>
     */
    private static function ownMethods(): array
    {
        $methods = [];

        foreach (self::types() as $type) {
            foreach ($type->getMethods() as $method) {
                if ($method->getDeclaringClass()->getName() === $type->getName()) {
                    $methods[$type->getName() . '::' . $method->getName()] = $method;
                }
            }
        }

        return $methods;
    }

    private static function shortName(string $type): string
    {
        $separator = strrpos($type, '\\');

        return $separator === false ? $type : substr($type, $separator + 1);
    }

    /**
     * @param ReflectionClass<object> $type
     *
     * @return list<string>
     */
    private static function ownMembers(ReflectionClass $type): array
    {
        $members = [];

        foreach ($type->getMethods() as $method) {
            if ($method->getDeclaringClass()->getName() === $type->getName()) {
                $members[] = $method->getName() . '()';
            }
        }

        foreach ($type->getProperties() as $property) {
            if ($property->getDeclaringClass()->getName() === $type->getName()) {
                $members[] = '$' . $property->getName();
            }
        }

        return $members;
    }
}
