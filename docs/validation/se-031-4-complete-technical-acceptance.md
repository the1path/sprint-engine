# SE-031.4 — Merged-candidate technical acceptance

30 November 2026. Tested Core `main` at
`90a10075b3a0923aa9175e296bd27b20d3806c05`, the merge of
[PR #40](https://github.com/the1path/sprint-engine/pull/40). The merged source
and the tested password-fix head `322f3bfbbba53da2d23812f338387d1fc71fba77`
have identical distributed bytes. The working tree was clean at the start.
Core is 0.3.0, schema 2, with WordPress 6.0 and PHP 8.0 floors.

## Focused check on the merged runtime

The extracted installation ZIP ran on a guarded, loopback HTTPS WordPress
7.1.5 / PHP 8.3.36 / MariaDB 10.11.11 site with native mysqli/InnoDB, captured
mail and blocked outbound WordPress HTTP. Chromium performed the following
checks with independent synthetic browser sessions.

| Check | Result |
| --- | --- |
| Signup with Unicode, apostrophe, backslash and double quote in one password | HTTP 303 to the exact canonical Ready URL |
| Native logout | Native session ended and the signup screen returned |
| Fresh native WordPress login using the same password | HTTP 302 to canonical Ready with the original Subscriber identity |
| Signup, logout, login and Ready | Exact member tables unchanged before explicit Start |
| Explicit Start, resume and completion | Each Sprint retained its exact canonical attempt and Step identity |
| Revoked access in the same signed-in session | Runner returned 403 and Dashboard omitted the restricted Runner link. Completed and in-progress Core rows matched exactly across the access change |

This verifies the fix for the previous fresh-login blocker. The earlier
[standalone acceptance record](se-031-4-final-technical-acceptance.md) preserves
the original failure and the current/floor MariaDB and targeted MySQL evidence
at `af691bec2566b090f482eee68923da3bad13ce49`. The focused
[SE-031.4.2 record](se-031-4-2-password-compatibility.md) covers the current and exact-floor WordPress/PHP stacks, native recovery, the finite password limit, MFA and the
registration database checks on the byte-identical password-fix build.
Affected users of an older candidate can recover through the native
password reset form. Their existing records are retained.

## Verified installation candidate

| Artifact | Value |
| --- | --- |
| ZIP | `sprint-engine.zip`, 96 entries, 589,031 bytes |
| Build time UTC | `2026-11-30T18:33:33.0151446Z` |
| SHA-256 | `bf88e929d19d585f95e2f5ca17d3161d90d3c25c7d41a83dfaff2132a287d5ef` |

The existing ZIP was reused. The independent package test passed. Every
entry matched both Git refs, the extracted test installation and the
documentation branch tip.

## Remaining owner and release gates

The full native, MySQL and floor browser matrices retain their source-specific
results. The merged-candidate check used the current HTTPS stack only. Normal
public fresh and aged registration, live mail and recovery, host/CDN privacy
and actual security-provider/MFA behavior still require owner acceptance.
SE-032 settings acceptance is already recorded. Tutorial owner acceptance,
actual WordPress 7.2 compatibility, WordPress.org listing/readme/screenshots,
version and changelog updates, and a future 0.4.0 publication are separate
decisions. The candidate is an unreleased installation artifact.
