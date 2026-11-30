# SE-031.4.1 — Core Installer Compatibility and Schema Verification

30 November 2026. [Issue #36](https://github.com/the1path/sprint-engine/issues/36),
[full archived specification](../discovery/se-031-4-1-issue.md),
[sanitized native evidence/results](se-031-4-1-results.json).
Fetched `main` verified merged PR #35 at
`28cab94e4253164c6fb68156d42a9877a0914b6d`; normal branch
`codex/se-031-4-1-installer-compatibility`, no worktree/discarded local work.
Unreleased candidate, draft and owner review only. Core **0.3.0**, schema **2**,
WP/PHP floors **6.0 / 8.0** unchanged. No Pro, WordPress-core, dependency, rewrite,
UX, new feature, version/schema, deployment, merge or release changes.

## Baseline and cause established before implementation

Latest unchanged main was copied into a freshly installed, guarded WP **6.0** /
PHP **8.0.30** / actual MySQL Community **8.0.45** site, with non-default prefix
`ix36_`, synthetic identities and blocked outbound HTTP/mail. Native
`activate_plugin()` hit the generic installation refusal. A test-only die handler
caught the message; positive assertions and a completion marker were required,
rather than accepting WordPress's possible zero-exit `wp_die` response.

| Native observation | Before activation | Refused activation |
| --- | --- | --- |
| Stored schema/version | absent / absent | absent / absent |
| Failure marker | absent | true |
| Enrolment table | absent | expected schema-2 columns and indexes present |
| Progress table | absent | not yet created; first table verification stopped installation |

The second native `dbDelta($sql, false)` repeatedly proposes five changes on the
first table: `id`, `user_id`, `sprint_id`, `attempt_number`, `current_step_id`,
from `bigint unsigned` to `bigint(20) unsigned`. Native column attributes, defaults,
nullability, auto increment and required composite indexes were already correct.
The exact plan, native type strings and marker values are retained in the results.

WP 6.0 compares the literal field type including display width. Current fixture
WP **7.1.5** contains WordPress's later integer-width handling; the native API
changelog identifies its introduction in **6.1**. MySQL omits integer display
width from metadata from 8.0.19, except `TINYINT(1)` and `ZEROFILL` cases. Display
width is not integer storage range. MariaDB 10.11.11 still reports
`bigint(20) unsigned`. Sources: [WordPress dbDelta](https://developer.wordpress.org/reference/functions/dbdelta/),
[WordPress change #49364](https://core.trac.wordpress.org/ticket/49364),
[MySQL 8.0.19 metadata change](https://dev.mysql.com/doc/relnotes/mysql/8.0/en/news-8-0-19.html),
[MySQL numeric type semantics](https://dev.mysql.com/doc/refman/8.0/en/numeric-type-syntax.html).
Exact local native WP6/current source was compared as well.

This confirms the earlier SE-031.3.1 finding on latest main. It is a specific
representation mismatch, not evidence that arbitrary remaining DDL is harmless.

## Small remediation and strict proof

`Database\Schema` is an internal schema-2 helper, not a general SQL parser or new
public extension API. The original `Migrations` definitions are unchanged.

1. Read native existing table/column metadata. Only when an actual column is
   exactly `bigint unsigned`, adapt that column's expected `bigint(20) unsigned`
   declaration to widthless form. Preserve every other clause. Fresh CREATE uses
   the original definition, then rereads metadata before the repeat check.
2. Pass that effective owned definition through native `dbDelta`. Its complete
   second plan must still be empty and SQL errors must still be absent. Healthy
   subsequent installation does not issue cosmetic `ALTER` statements.
3. Independently prove every required column's base type/range, unsignedness,
   nullability, default, auto increment/other extra attributes and declared text
   collation. Only the known widthless/20-width unsigned BIGINT pair is equivalent.
   Tinyint/boolean and zerofill distinctions are not normalized.
4. Prove InnoDB and all required primary, unique and lookup keys: names, uniqueness,
   complete ordered columns, sequence, full-column rather than prefix indexing,
   BTREE/ascending definition and visibility where native metadata supplies it.
   Missing, invalid, empty or failed metadata refuses proof.

The old explicit attempt-column and replacement-unique-key checks and ordering
remain. A legacy unique key is dropped only after replacement proof. Additive
repair remains native; incompatible or incomplete repair refuses marker advancement.
No existing table is dropped/recreated or engine-converted by the remediation.
Extra columns/keys are retained under the existing additive contract. InnoDB is
the existing transactional service requirement, now also proved at installation.
Unknown declarations in the internal schema-2 verifier require explicit review
instead of silently escaping validation.

There is no server-version bypass, global dbDelta filter/patch, English-plan
message whitelist, relaxed error handling or width-only schema migration.
Options/version/schema advance only after both tables pass. Tutorial preparation,
activation/upgrade ordering, retry/failure flag behavior, locks and public hooks
are retained. Ordinary requests still avoid reinstallation when metadata matches.

The foundation/migration repeat assertions now inspect the same effective SQL
that production passes to dbDelta. The empty-plan assertions remain; the
unmodified raw plan is separately captured to demonstrate the WP6/MySQL mismatch.

## Actual packaged-runtime matrix

Four isolated combinations used native mysqli/InnoDB, not emulation. Each suite
started from its own clean WordPress database snapshot and the candidate ZIP's
extracted plugin. Only guarded disposable database names/prefixes were reset.
Native SQL permission tests create/remove temporary database users. No live site,
production credentials, real mail or private extension source was used.

| Environment | MariaDB current | MariaDB floor | MySQL current | MySQL floor |
| --- | --- | --- | --- | --- |
| Database | 10.11.11 | 10.11.11 | 8.0.45 | 8.0.45 |
| WordPress | 7.1.5 | 6.0 | 7.1.5 | 6.0 |
| PHP | 8.3.36 | 8.0.30 | 8.3.36 | 8.0.30 |
| Fresh foundation/lifecycle | 46 | 46 | 46 | 46 |
| Focused schema/negative/retry | 60 | 60 | 60 | 60 |
| Actual CREATE/ALTER denials | 6 | 6 | 6 | 6 |
| Fresh concurrent creators/retry | 7 | 7 | 7 | 7 |
| Genuine schema-1 migration | 43 | 43 | 43 | 43 |
| Tutorial/installer concurrency | 164 | 164 | 164 | 164 |
| Progress | 145 | 145 | 145 | 145 |
| Attempts / mid-Sprint restart | 51 / 53 | 51 / 53 | 51 / 53 | 51 / 53 |
| Attempt history / recovery | 82 / 145 | 82 / 145 | 82 / 145 | 82 / 145 |
| Runner incl. HTTP | 305 | 305 | 305 | 305 |
| Native REST / settings | 120 / 41 | 120 / 41 | 120 / 41 | 120 / 41 |
| Participant access/return | 289 | 289 | 289 | 289 |
| Registration security | 267 | 267 | 267 | 267 |
| Registration DB race / usernames | 48 / 33 | 48 / 33 | 48 / 33 | 48 / 33 |
| Real TLS registration → Start → resume | 5 | 5 | 5 | 5 |

All listed checks passed. Before/after proof shows the first baseline table's
logical columns/indexes unchanged by the fix. All four final schemas have matching
logical column/index signatures, InnoDB, complete proof and schema/version
**2 / 0.3.0**, with failure flag cleared. On floor/MySQL the raw plan still contains
cosmetic width proposals on both tables, while effective plans are truly empty.
On MariaDB no normalization is necessary. Repeated healthy installation has
**zero CREATE/ALTER/DROP**, retaining exact attempt/progress records.

Focused native negatives include narrower/signed/tinyint/zerofill integers,
varchar length, datetime type, default, nullability, auto increment, missing
lookup key, wrong composite order, nonunique replacement and MyISAM. Test-only
fault injection blocks repair SQL with a successful no-op to prove that an empty
last-error alone cannot yield success. Empty/failed column/index/table metadata
and incomplete native plans are rejected. A native prefix index cannot satisfy
an expected full-column key. Exact stored rows survive each refused proof.
Normal missing-column repair and later retries recover safely.
Additional non-required FULLTEXT keys are retained; required key proof remains
strict and does not mistake an extra key's native metadata for a required BTREE.
Failed revalidation of an already-recorded schema-2 installation preserves its
prior markers and exact records while setting the failure flag that blocks
progress service use; it does not falsely erase historical version information.

Actual restricted SQL users lack CREATE/ALTER while retaining enough option-write
permissions for the failure marker. They cannot advance schema/version. Healthy
independent installers both prove the existing schema; simultaneous fresh
creators can succeed or return a safe race refusal, followed by an idempotent
retry with complete schema and empty tables. No new lease/lock architecture was
introduced. Child fixtures clear bootstrap option caches after barrier/marker
setup so fixture changes are not hidden by stale per-request cache values.

Browser checks use Chrome 158.0.8127.37 / Playwright 1.62.1 / Node 24.22.3, actual
loopback TLS and native WordPress sign-on. A client-only certificate exception and
local host mapping do not change machine DNS/trust. They verify readable native
Subscriber identity, exact canonical Ready with no progress, explicit authenticated
Runner Start creating one attempt, and reload resuming that same attempt/Step.
Registration/hash/reset, native account settings, nonce/access/cross-Sprint and
historical attempts remain covered by the listed suites.

PHPCS, changed PHP lint on 8.0/8.3, browser JS syntax, **43 JS tests**, **19 asset
checks**, release metadata, diff checks and the exact **96-file** package pass.
The local artifact is rebuilt after the final commit; handoff reports exact SHA,
path, modification time and hash. Final ZIP bytes are compared with the installed,
tested runtime on every lane. The ZIP is ignored, not committed or released.

Harness notes: pretty permalinks were configured for the existing Tutorial link
assertions. One floor registration limiter assertion crossed UTC **12:20:00**;
native stored expiry groups straddled the 600-second window boundary. The
unmodified suite passed **267** on rerun outside that boundary. No budget, token,
assertion or security behavior was changed. This timing observation does not
establish the cause of the owner's separate intermittent verification report.
An intermediate rerun found missing packaged root files in disposable fixtures;
the same ZIP was re-extracted and all 96 runtime files compared before final
focused/browser runs. The fixture loss cause is not established; it did not
require a source change.

For reproduction, activate the candidate on an isolated native MySQL/MariaDB site
marked as described in [the guarded registration setup](se-031-3-native-registration.md#reproduction).
Set `SE_TEST_WP_ROOT` and `SE_TEST_DISPOSABLE=yes`, then run
`composer test:installer`. It requires `proc_open`. The separate
`tests/integration/installer-permissions.php` requires `SE_TEST_DB_ADMIN=yes` and
disposable SQL administrator grants. Use a lowercase non-default prefix and fresh
per-suite databases; never point these destructive fixtures at an ordinary site.

## Owner acceptance and remaining gates

Issue #36 records **all SE-032 staging checks passed**, as owner-reported
acceptance. It is also recorded in SE-032 validation/development. No exact deployed
archive provenance, unreported host coverage or full independent SE-031.4
certification is inferred. This installer candidate still requires owner review.

Owner should identify the exact ZIP/source, back up existing installations,
verify actual host activation and schema-1/2 upgrade/retry without data loss,
confirm native settings/Tutorial remains opt-in, then repeat registration,
explicit Start/resume and existing member access. Do not weaken verification to
force an unsupported host through acceptance.

Still separate: Pro History retention/table-definition and floor Journey autosave
investigations (no Pro changes or new common-cause claim); full host/security/
CDN/cache/mail/commerce acceptance; fresh/aged-form retest of intermittent
verification; WordPress 7.2; Tutorial owner acceptance; separately approved
WordPress.org listing/readme/FAQ/screenshots, version/changelog and release-package
preparation. Older reports retain their historical labels; they are not fresh
passes here. No new Pro regression/installer remediation was attempted.

**NOT RUN / not certified:** MySQL 8.4/other DB versions, drop-ins, pools,
proxies/multiwriter, official SQLite integration, production hosting/mail/CDN/
security providers/load, live commerce or complete third-party acceptance.
No merge, deployment, publication or release occurred. Stop for review.
