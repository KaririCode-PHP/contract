# Contract 3.0: the consumers of what it removes

KaririCode Specification §32.4 (E-102) lets 3.0.0 remove 21 types without a
deprecation of their own. In return it asks for a current search of the
consumers, a decision on each one, a review of the names that are put together
at run time and the exact difference between the APIs. This document has them,
and adds the four DI contracts and the four collection getters.

## The search

On 2026-12-30, on the default branch of every repository of the KaririCode-PHP
organization, at the commit that GitHub served that day. It read every text
file: source, tests, examples, documents, configuration and lock files. It
looked for:

- the namespaces of the removed types, with one or two backslashes, also in
  group imports and in imports of a namespace;
- the short names of the types: the unusual ones, such as `ProcessingResult`,
  alone, and the common ones, such as `Logger`, behind `Logging\`, `DI\` or
  `Processor\`, or on a line that names this package;
- the four getters, and the names of the collection contracts;
- every PHP string literal with `KaririCode\Contract`, read with PHP's
  tokenizer, the same text in files of other languages, and class aliases;
- the constraint on `kariricode/contract` in each `composer.json`.

Packagist listed 45 packages that depend on this one, all of them KaririCode's.

## Who uses them

| Repository, revision | What it uses | Decision |
|---|---|---|
| dataflow `1fe60165` | `ProcessorPipelineBridge` unwraps a `ProcessingResult`, and one test implements it | [dataflow #19](https://github.com/KaririCode-PHP/dataflow/pull/19) reads the result by its methods and names the type no more. The change is ready; its constraint stays `^2.13` until 3.0.0 is published |
| data-structure `913b69ba` | `ArrayList` and `LinkedList` implement `Structural\Collection` with `getItems()`; its other structures offer the same method | done in [2.2.0](https://github.com/KaririCode-PHP/data-structure/releases/tag/v2.2.0): it has `items()`, keeps `getItems()` as deprecated and accepts `^2.0 \|\| ^3.0`. It implements neither `BPlusTreeCollection` nor `Structural\Serializable` |
| processor-pipeline `465acd41` | the docblocks of two classes and its ADR-005 name `ValidatableProcessor` or `ProcessingResult` | no code uses them; the text changes in its next release |
| redis `4f002fd4`, mcp `1888fc3d`, observability `432758c2`, logging `b3027eea` | documents name `Logging\Logger` or the `Logging` interfaces | no code uses them; the text changes when the document is next edited |
| devkit `cb92e257` | its PHAR carries four exception interfaces of this package, required as `~2.17.2`; its copy of the Specification manifest lists the 21 types as data | stays on 2.17 until it chooses 3.0; its code uses none of the removed types |
| examples `35bcac2b` | the recorded data of four experiments name them | kept: they describe 2.x |
| specification `3e349ea8` | the text of E-102, and the script that writes the 21 names into its manifest | kept |

One internal repository calls `getItems()` on collections of data-structure and
follows its release. The `getItems()` of cache is the one of PSR-6.

No code uses the sixteen logging types, the four DI contracts,
`Structural\BPlusTreeCollection` or the three attribute types.

## Who receives it through kariricode/exception

Eleven libraries require kariricode/exception `^3.0` and not this package, although
nine of them use its types. exception 3.1.0 accepts `^2.14.1 || ^3.0`, so these
libraries can receive 3.0.0 on the next update of a project. The latest release
of each was tested with exception 3.1.0 and 3.0.0, and nothing changed: the
[quality record of exception 3.1.0](https://github.com/KaririCode-PHP/exception/blob/v3.1.0/docs/quality/QD-V4120-COMPLIANCE.md#both-major-versions-of-contract)
has the list and the results. query-filter 3.1.0 requires exception `^2.1.7`,
which stays on 2.x.

## Names put together at run time

A search for imports does not see a name inside a string. Outside this
repository, the string literals with `KaririCode\Contract` are of three kinds:

- **Complete names.** Those of class-discovery, cli, devkit, documentation,
  event-dispatcher, framework, property-inspector, serializer and template are
  types that 3.0.0 keeps. They include the names that cli writes into the
  projects it generates.
- **The start of a name, completed at run time.** A conformance test of
  authorization and one of template add the name of an exception family.
  `bin/build-phar.php` of devkit maps the prefix to the folder of the source.
  `tools/manifest.py` of the Specification adds the 21 names of E-102, which it
  writes as data.
- **The start of a name, only compared.** Conformance tests of 21 repositories
  compare the namespaces that a file imports.
  `labs/ecosystem-integration/checks/composition.php` and one experiment of
  examples group types by the prefix, and a test of documentation compares the
  namespace of an index.

Apart from the Specification, and the data of devkit and examples in the table
above, none of them names a removed type. Three repositories call `class_alias`,
for other types.

## The difference between the APIs

| Change | Types | Decision |
|---|---|---|
| Removed | the four DI contracts deprecated in 2.11.0 | ADR-005, Specification §32.3 |
| Removed | the sixteen types of `Logging` | ADR-015, Specification §32.4 |
| Removed | five types of `Processor` | ADR-016, Specification §32.4 |
| Renamed, deprecated in 2.18.0 | `getItems()`, `getMinimum()`, `getMaximum()` and `getOrder()` | Specification §32.3 |

`BackwardCompatibilityTest` compares 3.0.0 with the unchanged snapshots of nine
2.x releases. `onlyTheAuthorizedMajorVersionChangesArePresent` fails when a
change of this list is missing and when there is any other, and
`aRenamedQueryKeepsTheSignatureOfItsPredecessor` compares the renamed ones.

## What this means for a release

- **A package that asks for `^2.x` stays on 2.x.** That is every repository that
  requires this package (devkit asks for `~2.17.2`), except two: exception 3.1.0
  and data-structure 2.2.0 accept 3.0 next to 2.x.
- **A project may receive 3.0 without asking for it**, when nothing in it asks
  for `^2.x`. If its own code uses these interfaces, it should require the major
  version that it needs.
- **2.18.0 comes first.** Specification §32.3 asks for one minor release
  between the deprecation of the getters and their removal.
- **3.0.0 is published with the migration of its dependents** (ADR-002). The
  changes of dataflow and data-structure had to be ready before its tag, and
  they are. A release that requires only `^3.0` comes after the tag, because
  Composer resolves it only when 3.0.0 exists.
- **The others change their constraint**, after their tests pass with 3.0.0. In
  31 repositories a conformance test repeats the constraint and changes with it.

## What the search cannot see

- Applications and private packages outside the organization. Packagist lists
  packages, not applications.
- Branches other than the default one.
- GitHub's code search returned nothing, not even the uses listed above, so it
  is not counted as evidence.
