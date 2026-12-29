# Contract 3.0 migration ledger

Status: **in progress; not admitted**.

Baseline: signed v2.17.4, main `6b29e4867a790b0f839bce9e68ac81180f7e7f8a`.
Specification 4.11.0; DevKit 1.15.0.

| Workstream | Disposition |
|---|---|
| ADR-005 deprecated DI contracts | Removed; historical API snapshots retained and exact removal tested |
| ADR-014 logging rename and inherited logging API | Pending coordinated consumer migration |
| ADR-002 inherited collection deviations | Collection items and B+ tree queries migrated; order exposed as a read-only property contract; consumer validation pending |
| ADR-002 other inherited deviations | Pending; no blanket exceptions authorized |
| Exception 3.x | Pending Contract 3.0 candidate validation |
| Parser | Pending Contract ^3.0 and Exception ^3.0 integration, including competitive performance gates |
| §32.3 collection deprecation | Earlier ADR-002 names the inherited deviations but does not replace the explicit minor-release deprecation required by §32.3; verify and publish a compatible deprecation increment before 3.0 |
| Remaining consumers | Inventory, migrate in dependency order, test and admit each package |
| G1–G6 | Not yet established for 3.0 |

No 3.0 tag, release, or admission is implied. The historical 2.x quality
record is not evidence of admission for this candidate. Keep this branch
unmerged until the full candidate and its consumer migrations are validated.
