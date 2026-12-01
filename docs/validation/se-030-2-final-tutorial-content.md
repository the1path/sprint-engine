# SE-030.2 — Owner-finalised Tutorial Sprint

[Issue #42](https://github.com/the1path/sprint-engine/issues/42) and [archived specification](../discovery/se-030-2-issue.md).

## Saved source and fidelity

On 1 December 2026, the existing authenticated WordPress administrator session
identified the published, admin-only Tutorial in **Sprints**. WordPress
**Tools → Export** supplied the saved records in separate Sprints and Sprint
Steps WXR downloads. The comparison selected the marked Tutorial and its
associated Steps only. It verified six saved positions, the starting Step and
each next-Step relationship before stripping the source identifiers. The
[sanitized fixture](../../tests/fixtures/tutorial-owner.json) contains the
authored fields and raw native blocks used for comparison. The extraction used
the saved WordPress records through a read-only export.

The title uses the authored hyphen. The introduction, all ordered Step titles
and bodies, stages, Task modes, Launchable setting and four completion
paragraphs match the source. The comparison also covers the blank excerpts,
unset Sprint duration and Step estimates, blank CTA fields and absence of
featured media. Step 1 retains its nested bullet list, inline bold, line breaks
and trailing empty paragraph. At owner review, Step 2's Meta Boxes guidance
was corrected to list the three Core panels and say that **Recommended next Sprint**
appears when Sprint Engine Pro is installed. The expected fixture includes this
owner-approved correction and preserves the emphasis on all four panel names.

The three saved internal links resolve to the destination site's WordPress
admin, Add New Sprint screen and My Sprints route. The link labels and
new-tab attributes match the source. WordPress 6.0 receives its native inline
list format with a nested HTML list and legacy heading and list wrappers.
Current WordPress receives the saved List Item block hierarchy. All prose
remains localizable using Core's text domain and an allowlist for the authored
inline HTML.

The optional installer continues to create the example only on explicit
opt-in. The comparison leaves marker identity, admin-only access, restore,
transaction and upgrade rules to the existing installer and acceptance
coverage. Review the copy on a fresh disposable installation.
The [SE-030 and SE-030.1 record](se-030-first-install-tutorial.md) retains the
prior functionality evidence and owner-review checklist.

## Focused verification

The guarded Tutorial integration suite passed 145 assertions on WordPress
7.1.5 with PHP 8.3.36 and 145 on WordPress 6.0 with PHP 8.0.30. Both used
MariaDB 10.11.11 and fresh databases with a non-default table prefix. The
checks compare the installed records against the saved fixture field by field.
They also check separate WordPress admin and home subdirectory paths,
administrator-only access, rollback after partial writes and a failed commit,
concurrent opt-ins, and sentinel edits surviving repeat install, upgrade and
restore.

The owner-review correction passed the same 145 assertions on both pairs,
including the exact Step 2 block markup and inline emphasis. PHP lint passed on
both PHP versions, and the changed content file passed PHPCS.

For the original candidate, Chromium 158 passed on both WordPress/PHP pairs.
It used the native Welcome and
Settings flow to opt in, compared the rendered introduction and all six Steps
with the source, followed the three new-tab links, and checked the completion
message and empty CTA. It covered resume, restart, guest and member denial, and
Runner layout at 1440, 768, 390 and 320 pixels. The Sprint and all six Steps
opened, saved and reopened in Gutenberg with valid blocks and stable serialized
content.

PHP lint passed for the changed PHP files on both PHP versions. The Core PHPCS
ruleset, JavaScript syntax check, release metadata checks and runtime-only ZIP
checks passed. The draft PR records the ZIP built from its exact commit and the
archive digest.

Use separate fresh disposable WordPress databases for integration and browser
verification. Start integration with Core inactive. For the browser fixture,
activate Core and run against a loopback WordPress server with pretty
permalinks. Use the PHP binary for the tested WordPress/PHP pair and set
`SE_TEST_DISPOSABLE=yes`, `SE_TEST_WP_ROOT` and the other local fixture variables
as described in the [existing reproduction instructions](se-030-first-install-tutorial.md#reproduce).

```sh
php tests/integration/tutorial.php
php tests/browser/tutorial-fixture.php > tutorial-fixture.json
SE_BROWSER_ENGINES=chromium node tests/browser/tutorial.cjs tutorial-fixture.json
php tools/package.php
php tests/package.php
php tests/release.php
```

The issue scope covers the Tutorial copy and focused Core checks. WordPress
7.2, live hosting, Pro and commerce acceptance remain separate.
