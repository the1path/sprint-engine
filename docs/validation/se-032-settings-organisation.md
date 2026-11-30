# SE-032 — Settings Organisation and Final Admin Polish

30 November 2026. [Issue #34](https://github.com/the1path/sprint-engine/issues/34),
[archived specification](../discovery/se-032-issue.md),
[sanitized executed results](se-032-results.json).
Fetched `main` includes merged PR #33 at
`7a67f8b7fe7c3195b628ad1c078087bf1a5a27e0`. Work uses
`codex/se-032-settings-organisation`, without a worktree or discarded local work.
Core **0.3.0**, schema **2**, WordPress/PHP floors **6.0 / 8.0** remain unchanged.
Unreleased source and draft PR for review; no merge, deployment or release.

## Presentation and retained contracts

The existing **Sprints → Settings** page and slug now use native navigation links:

| Tab/query value | Existing controls |
| --- | --- |
| General / `general` | Member Dashboard link/CTA; independent Tutorial install, restore, open, edit and skip actions |
| Participant Accounts / `participant-accounts` | All modes, destinations, prerequisites, security guide, explicit confirmation and native-form preference; independent participant form |
| Branding / `branding` | Full logo/media, colours/automatic primary text, typography, corners, live preview, branding save and reset |

The base URL, missing/invalid/structured tab inputs select General. Tab links use
an exact allowlist and `aria-current="page"`; no saved preference, new route,
storage, settings migration or JavaScript tab framework exists. Only selected
controls render. Media, colour picker, fonts and preview assets load only on
Branding; participant enhancement loads only on Participant Accounts. Common
scoped spacing/wrapping CSS preserves WordPress's administration layout.

Settings API forms keep their original option groups, nonces, capabilities and
sanitizers. Native validated form referers retain the selected tab on success or
validation error; no redirect filter is installed. Reset has a fixed Branding
return, and Tutorial success/skip has a fixed General return. Nonce/capability
failures retain native WordPress error handling. Settings errors render once;
there is no extra unrelated success notice or General Save button.

Setup links now target Participant Accounts, retaining the section anchor.
Gutenberg hides ordinary PHP admin notices in its no-JS container, so the same
existing setup warning is also presented through its native notice store, only
for authorized Sprint/Step block editors when setup needs attention. Classic/
no-JS notices remain; other editors receive no notice asset. Relevant Core,
Tutorial, documentation and test links were audited. The available Pro source
has no matching settings/participant-anchor links requiring a change; it was not
modified or copied into Core.

Legacy base `#sprint-engine-participants` bookmarks receive a narrow client-side
redirect only when the fragment matches exactly and no `tab` query exists.
Fragments are unavailable to PHP. Without JavaScript the old bookmark opens
General and the Participant Accounts link remains usable. New deep links work
without JavaScript. No server-side fragment detection is claimed.

Unconfirmed/invalid/unavailable native registration remains amber. Neutral blue
appears only with saved valid confirmation and passing current objective checks;
it is not security certification. Native closure status is separate and reports
actual policy. Navigation never confirms or rotates a valid generation; an
already-open registration form still submits after visiting all tabs. Mode
switching retains saved destinations and preferences. All underlying policy,
confirmation, security and save semantics are unchanged.

Tutorial copy now describes administrator-only availability without claiming
an absent/unready tutorial is already published and ready. Existing availability,
initial-install decisions and content are preserved. The native signup happy
path omits the repeated original-Sprint fallback paragraph. Delegated and
interrupted/partial authentication contexts retain it, together with native
sign-in/recovery and the exact safe canonical URL. No registration controller,
access, token lifetime, authentication, cookie, limiter or progress code changed.

## Owner acceptance and intermittent observation

Issue [#36](https://github.com/the1path/sprint-engine/issues/36) records the owner's
acceptance of **SE-032** staging checks: all passed. Recorded 30 November 2026 as
owner-reported acceptance, separate from this report's local evidence and full
SE-031.4/release certification. No additional installed-build provenance or host
coverage is inferred from that report.

Issue #34 records the owner's acceptance of **SE-031.3.1** staging checks:
readable duplicate usernames, form layout, account creation/authentication/return
and administrator confirmation all passed. This is **owner-reported acceptance**,
separate from the local evidence here and from full SE-031.4 acceptance. It is
also recorded in the [earlier validation](se-031-3-1-registration-polish.md).

The owner reported one intermittent “This form could not be verified” after a
form was reportedly open about 15 minutes in an incognito window on staging
using Coming Soon/bypass routing. Refresh and resubmission succeeded. The cause
is unconfirmed; browser/form lifetime, caching, host bypass and other provenance
conditions have not been isolated. Retest fresh and aged forms under normal
public-equivalent routing/cache during SE-031.4. No lifetime or security change
was made on this observation. No private site, bypass values or personal data
are recorded.

## Executed verification

All installations/databases were guarded, disposable and loopback-only, using
synthetic identities, blocked outgoing HTTP/mail, captured local mail, native
mysqli/InnoDB and local TLS for registration. Client-only host resolution and
certificate exceptions did not change machine DNS/trust. Current WordPress was
7.1.5; the [official release archive](https://wordpress.org/download/releases/)
was checked. Exact-floor testing uses actual historical WordPress 6.0/PHP 8.0.

| Executed check | Current MariaDB | Exact floor MariaDB | Current MySQL |
| --- | --- | --- | --- |
| WordPress / PHP | 7.1.5 / 8.3.36 | 6.0 / 8.0.30 | 7.1.5 / 8.3.36 |
| Database | 10.11.11 | 10.11.11 | 8.0.45 Community |
| All 20 Core integration suites | 2,285 PASS | 2,284 PASS | General matrix not rerun |
| New settings integration (included above) | 41 PASS | 41 PASS | 41 PASS from fresh ZIP |
| New real HTTPS settings browser | 77 PASS | 77 PASS | 77 PASS |
| Registration / restricted storage / DB race / usernames | 267 / 4 / 48 / 33 PASS | 267 / 4 / 48 / 33 PASS | 267 / 4 / 48 / 33 PASS |
| Existing HTTPS registration browser | 99 PASS | 99 PASS | 99 PASS |
| Body/mail/identity boundaries / accessibility / polish browser | 11 / 6 / 22 PASS | 11 / 6 / 22 PASS | 11 / 6 / 22 PASS |
| Current unmodified Pro adapter, both load orders | 10 PASS | Not run | 10 PASS |
| Actual WooCommerce 11.3.1, HPOS, synthetic offline checkout | 15 PASS | Not run | 15 PASS |
| Existing no-JS participant-access browser | 39 PASS | 39 PASS | Not rerun |
| Existing branding/media and typography browser, retained snapshots | PASS | PASS | Not rerun |
| Existing six-Step Tutorial browser journey (Chromium) | PASS | PASS | Not rerun |

The Core matrix includes foundation, authoring, structure, progress, migrations,
attempts/restart/recovery/history, Runner with actual HTTP, Dashboard, Runner
admin, REST, branding, settings, polish, validation, prefixing, Tutorial lifecycle
and participant access. Existing authentication, idempotency and cross-Sprint
assertions remain. Tutorial's separate lifecycle suite passed 164 checks per lane.

The new browser suite covers all tabs with JS and no-JS, inactive forms/assets,
safe tampered-tab fallback, old/new URLs, generation/data preservation, confirmation
and objective failure, retained provider URLs, save/error/reset returns, notices,
Tutorial skip/install/restore/unready states, keyboard navigation and capability/
nonce/GET rejection. Existing suites cover media, all colours/contrast/fonts,
privacy/recovery, external providers ignoring returns, restricted/unknown access,
native MFA, partial sign-in and exact encoded/subdirectory returns with no attempt
before explicit Start. Pro checks use the current adapter with one classifier;
no private implementation is included.

PHPCS, all PHP lint on **8.0 and 8.3**, runtime/browser JS syntax, **43 JS tests**,
**19 asset checks**, **48 metadata checks**, package checks and diff checks pass.
Commands used the existing Composer script bodies directly with PHP because
Composer is not on PATH, including `php vendor/bin/phpcs`, the guarded integration
scripts, `node --test tests/js/*.test.cjs`, and the committed browser scripts.
Chrome **158.0.8127.37**, Playwright **1.62.1**, Node **24.22.3** were used.

Harness corrections retained assertions: browser links/save labels now follow the
tabs; native picker/disclosures are opened before editing; the typography fixture
finishes its native theme transition before measuring rewrite retention. A first
current Runner HTTP run timed out; a clean rerun passed all 305 checks without a
product change. The legacy no-classifier Pro suite was attempted against the
installed current adapter and failed its old fixture precondition; it is not
counted as a pass or substituted for full Pro acceptance. Current adapter and
commerce fixtures explicitly load their intended stack and avoid two classifiers.

## Visual review

Inspected synthetic screenshots: [General](images/se-032/general-desktop.png),
[unconfirmed](images/se-032/participant-unconfirmed.png),
[operational](images/se-032/participant-operational.png),
[full desktop branding](images/se-032/branding-desktop.png),
[390px branding](images/se-032/branding-390-1.png),
[320px RTL tabs/accounts](images/se-032/participant-accounts-320-1.png),
[200% RTL branding](images/se-032/branding-640-2.png),
[native editor notice](images/se-032/editor-notice.png),
[simplified native guest form](images/se-032/native-form-rtl.png).
Controls and wrapping remain readable and the full preview remains intact.
Long labels/RTL are simulated; 200% CSS zoom uses a 640px viewport (320 effective
CSS pixels). WordPress's native admin-frame minimum width is retained, without a
global toolbar/layout override. This is not full translated-locale or physical
assistive-technology certification.

## Installation ZIP and remaining gates

The fresh candidate has one `sprint-engine/` root and exactly **95 runtime files**,
source-byte equality, no extras, symlinks, docs/tests/vendor, local paths or secret
markers. Fresh standalone WordPress installations from the extracted ZIP passed
foundation **46**, settings **41**, registration **267**, DB race **48** and
username **33** checks on both floor/MariaDB and current/MySQL. No success is
inferred merely from a zero process exit.

After committing, `dist/sprint-engine.zip` is rebuilt and checked against the
exact final Git source. The handoff reports source SHA, absolute local path,
modification time, SHA-256 and file count. The ignored ZIP is for installation
review, is not committed or published, and plugin version alone does not identify
this unreleased build.

Owner review checklist:

1. Identify the candidate by source SHA/hash; review the three tabs, native save/
   error/reset returns, Tutorial actions and mobile/keyboard/no-JS presentation.
2. Review amber versus operational confirmation, native closure status, guide and
   direct setup notices from Dashboard and Sprint/Step editors.
3. Review the ordinary signup copy and retained external/interrupted recovery,
   native MFA/sign-in, canonical return and explicit Start/resume.
4. During SE-031.4, retest fresh/aged forms with public-equivalent routing/cache;
   complete host/security/mail/commerce and owner acceptance before release prep.

**NOT RUN / unresolved release gates:** full Pro History/Journey/protected-resource
acceptance, production hosting/CDN/cache/TLS/mail/security-provider testing,
sustained load, live gateways, other browsers, actual translated RTL locales,
physical assistive technology and password-manager products. The existing Pro
History retention/table-definition assertion, floor Journey native autosave
failure and fresh WP 6.0/MySQL 8 `dbDelta` display-width activation refusal remain
separate SE-031.4 investigations. Their assertions were not changed or suppressed;
earlier baseline evidence is historical and not a fresh pass here. WordPress 7.2
compatibility, fresh tutorial owner acceptance, WordPress.org listing/readme/FAQ/
screenshots, version/changelog and release package review remain separate release
preparation. Feature freeze otherwise remains. Stop for owner review.
