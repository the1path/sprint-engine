# SE-031.4 — Consolidated Core technical acceptance

30 November 2026. The standalone candidate is fetched `main` at
`af691bec2566b090f482eee68923da3bad13ce49`, including merged [PR #37](https://github.com/the1path/sprint-engine/pull/37).
The work started from a clean checkout. Local acceptance is blocked by a
confirmed fresh native sign-in failure. Core remains 0.3.0 with schema 2 and
WordPress 6.0 / PHP 8.0 compatibility floors. The candidate includes unreleased
development changes.

## Executed on the pinned candidate

Each native suite started with a fresh, explicitly marked disposable database,
a non-default prefix, synthetic identities, native mysqli/InnoDB, captured mail
and blocked outbound WordPress HTTP. The installed plugin was extracted from the
verified candidate ZIP. The Runner, Dashboard and REST suites also exercised
real loopback HTTP.

| Check | Current WP 7.1.5 / PHP 8.3.36 | Floor WP 6.0 / PHP 8.0.30 |
| --- | --- | --- |
| MariaDB 10.11.11 general regression, installer, Tutorial, registration and both restricted-grant suites | PASS, 28 scripts and 2,729 PASS lines | PASS, 28 scripts and 2,728 PASS lines |
| MariaDB installer, repeat verification and independent workers | PASS, 60 + 7; restricted CREATE/ALTER, 6 | PASS, 60 + 7; restricted CREATE/ALTER, 6 |
| MariaDB native registration, username generation, database races and restricted state storage | PASS, 267 + 33 + 48 + 4 | PASS, 267 + 33 + 48 + 4 |
| MariaDB migration, Tutorial and exact attempt history | PASS, 43 + 164 + 82 | PASS, 43 + 164 + 82 |
| MariaDB Runner, Dashboard and REST, including HTTP | PASS, 305 + 149 + 163 | PASS, 305 + 149 + 163 |
| MySQL 8.0.45 targeted packaged activation, installer, native registration and database race | PASS, 60 + 267 + 48 | PASS, 60 + 267 + 48 |
| Standalone packaged HTTPS Chromium signup → canonical Ready → explicit Start and resume | Covered by the floor smoke and current native suites above | PASS, 5 checks |

Counts in the first row include the listed MariaDB subsets. The general run
used every integration entry in `composer test`, plus `test:installer`,
`test:registration`, `test:tutorial`, `installer-permissions.php` and
`participant-registration-storage.php`. The registration and installer
permission failures asserted safe refusal and exact retention. The MySQL smoke
targeted the fresh activation regression and the native registration path.
Earlier four-stack migration, permissions, Tutorial, concurrency and browser
results remain available as historical evidence. [SE-031.4.1 installer validation](se-031-4-1-installer-compatibility.md).

PHP lint passed on all 109 tracked PHP files under both binaries. Runtime
PHPCS, 41 JavaScript syntax checks, 43 JavaScript tests, and the release metadata
suite (48 PASS lines) passed. The repository package builder and independent
allowlist and entry-byte verifier passed.

| Artifact | Value |
| --- | --- |
| ZIP | `sprint-engine.zip`, 96 entries, 588,864 bytes |
| Build timestamp (UTC) | `2026-11-30T15:28:20.0955369Z` |
| SHA-256 | `82db8cfecc2f3a6e4ef9a527a32e61a198c2a4108a5a3edd9bee69c8ed20ace1` |

## Confirmed fresh native sign-in failure

On the current stack a fresh WordPress sign-in rejected an exact password
accepted by Core signup. The same behavior reproduced on the packaged
standalone floor fixture with two independent test accounts. All four floor
registrations returned HTTP 303, reached canonical Ready, and stored hashes
that verified against the entered password. Fresh native sign-in produced
these results after starting a separate native HTTP cookie session for each account.

| Password control | Native login | Canonical Ready in fresh session |
| --- | --- | --- |
| Ordinary password | HTTP 302 | Yes |
| Apostrophe | HTTP 200, incorrect password | No |
| Backslash | HTTP 200, incorrect password | No |
| Unicode without either punctuation character | HTTP 302 | Yes |

Core unslashes the registration password before native insertion and uses
explicit credentials for its initial WordPress sign-in. The native WordPress
login path takes its password from the slashed POST when gathering its own
credentials. Separate review is required before acceptance. No runtime fix
was attempted.

## Remaining acceptance

The focused participant-access suite exercised a single-site installation.
Full multisite,
other database/platform combinations, production mail and security providers,
hosting/CDN cache isolation and live commerce remain outside this result.
Retest normal fresh and aged signup on the intended host and record the
outcome, including any site access restriction that bypasses the normal route.
[Operator registration checklist](../participant-registration-security.md).

The SE-032 staging settings acceptance is already recorded. Tutorial owner
acceptance, actual WordPress 7.2 compatibility, listing/readme/screenshots,
version/changelog and publication remain separate gates for a future 0.4.0
release. [SE-032 validation](se-032-settings-organisation.md).
