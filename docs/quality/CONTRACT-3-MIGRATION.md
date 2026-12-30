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
- the short names of the types, alone;
- the four getters, and the names of the collection contracts;
- class names built from the prefix `KaririCode\Contract\`, and class aliases;
- the constraint on `kariricode/contract` in each `composer.json`.

Packagist listed 45 packages that depend on this one, all of them KaririCode's.

## Who uses them

| Repository, revision | What it uses | Decision |
|---|---|---|
| dataflow `1fe60165` | `ProcessorPipelineBridge` unwraps a `ProcessingResult`, and one test implements it | [dataflow #19](https://github.com/KaririCode-PHP/dataflow/pull/19) reads the result by its methods and names the type no more. Its constraint stays `^2.13` until 3.0.0 is published |
| data-structure `913b69ba` | `ArrayList` and `LinkedList` implement `Structural\Collection` with `getItems()`; its other structures offer the same method | stays on 2.x until a release has `items()`; it implements neither `BPlusTreeCollection` nor `Structural\Serializable` |
| processor-pipeline `465acd41` | the docblocks of two classes and its ADR-005 name `ValidatableProcessor` or `ProcessingResult` | no code uses them; the text changes in its next release |
| devkit `cb92e257` | its PHAR carries the source of this package, required as `~2.17.2`; its copy of the Specification manifest lists the 21 types as data | stays on 2.17 until it chooses 3.0; its code uses none of them |
| examples `35bcac2b` | the recorded data of four experiments name them | kept: they describe 2.x |
| specification `3e349ea8` | the text of E-102 | kept |

One internal repository calls `getItems()` on collections of data-structure and
follows its release. The `getItems()` of cache is the one of PSR-6.

No repository uses the sixteen logging types, the four DI contracts,
`Structural\BPlusTreeCollection` or the three attribute types.

## Names put together at run time

Three places use the prefix `KaririCode\Contract\`, and none of them names a
removed type:

- the conformance test of console (`f7c81c45`) looks at the names of the types
  that are already loaded;
- `bin/build-phar.php` of devkit maps the prefix to the folder of the source;
- `labs/ecosystem-integration/checks/composition.php` of examples groups loaded
  types by the prefix.

## The difference between the APIs

| Change | Types | Decision |
|---|---|---|
| Removed | the four DI contracts deprecated in 2.11.0 | ADR-005, Specification §32.3 |
| Removed | the sixteen types of `Logging` | ADR-015, Specification §32.4 |
| Removed | five types of `Processor` | ADR-016, Specification §32.4 |
| Renamed, deprecated in 2.18.0 | `getItems()`, `getMinimum()`, `getMaximum()` and `getOrder()` | Specification §32.3 |

`BackwardCompatibilityTest::onlyTheAuthorizedMajorVersionChangesArePresent`
compares 3.0.0 with the unchanged snapshots of nine 2.x releases. It fails when
a change of this list is missing and when there is any other.

## What this means for a release

- **Merging 3.0.0 changes nothing for a consumer.** Every repository that
  requires this package asks for `^2.x`, or `~2.17.2` in devkit, so Composer
  keeps each of them on 2.x.
- **2.18.0 comes first.** Specification §32.3 asks for one minor release
  between the deprecation of the getters and their removal.
- **The components follow one by one.** ADR-002 publishes 3.0.0 together with
  the migration of its dependents. dataflow and data-structure change code; the
  others only widen their constraint, after their tests pass with 3.0.0.

## What the search cannot see

- Applications and private packages outside the organization. Packagist lists
  packages, not applications.
- Branches other than the default one.
- GitHub's code search returned nothing, not even the uses listed above, so it
  is not counted as evidence.
