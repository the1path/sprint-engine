# SE-033 — WordPress 7.2 release candidate compatibility

1 December 2026. The focused checks found no WordPress 7.2 RC regression
requiring a Core runtime change. Final WordPress 7.2 confirmation is open.
[Issue #44](https://github.com/the1path/sprint-engine/issues/44) ·
[Archived scope](../discovery/se-033-issue.md)

## Candidates and environment

- Fetched Core `main` was clean at
  `900b33e32b117ba2fd34922d3d5a32591e188288` (PR #43). The installed
  `sprint-engine-se-030-2-cfc66b4.zip` had 96 files and 589,600 bytes.
  Its SHA-256 was
  `fdd0e6284310d8532bd14ee2334664e6f0c74be831832bd5b46c45b3374adeeb`.
  Every entry matched the installed files, the merge and the approved runtime
  head `cfc66b435d1aaf75c619dcf375a3d076be08ed07`. The existing ZIP was reused.
- The official `wordpress-7.2-RC4.zip` identified itself as `7.2-RC4`, database
  revision `64486`. The SHA-256 was
  `863d533945edfcc0d444c3e3c8cff9441f53ae04ba453bf91f4d600a7b39ec05`.
  Its MD5 matched the package server. RC4 was the latest official candidate
  available on 1 December. [Release cycle](https://make.wordpress.org/core/7-2/) ·
  [RC4 package](https://wordpress.org/wordpress-7.2-RC4.zip)
- Separate disposable databases shared PHP 8.3.36, MariaDB 10.11.11
  with native mysqli/InnoDB, a non-default table prefix and Chromium
  (Chrome 158.0.8127.37). The fresh standalone installation used loopback HTTP.
  The populated upgrade used loopback HTTPS. Identities and uploads were
  synthetic, WordPress outbound HTTP was blocked and mail was captured locally.

## WordPress changes reviewed

Core uses the native block editor, the `core/notices` store, metaboxes and
native featured images. Runner branding uses `wp_enqueue_media()` and the
native media modal. The Runner renders saved blocks through WordPress content
filters, and the Tutorial passes allowed inline HTML through `wp_kses()`.
No Core calls use the deprecated media isolation helpers or depend on
Emotion-specific component styling. Saved revisions, REST cookie/nonce
requests, native sign-in and password reset were the relevant REST and identity
surfaces. Core's Sprint and Step types are excluded by WordPress's default
random-content eligibility. [Field Guide](https://make.wordpress.org/core/2026/11/20/wordpress-7-2-field-guide/) ·
[Media changes](https://make.wordpress.org/core/2026/11/17/media-changes-in-wordpress-7-2/) ·
[Editor component changes](https://make.wordpress.org/core/2026/11/10/editor-components-updates-in-wordpress-7-2/)

## Executed checks

| Check | Result |
| --- | --- |
| Standalone activation and Tutorial | PASS. Fresh activation offered an explicit install. The six owner-authored Steps and Sprint saved and reopened in Gutenberg with valid blocks. Chromium verified the administrator-only notice, links, routes, completion, resume, restart, guest/member denial and responsive behavior. The native Tutorial suite passed 145 assertions after the comparison change described below. |
| Native Sprint and Step authoring | PASS. First save unlocks Quick Add. Five Steps, ordering, native metabox save/reopen, notices, publishing, Launchable, removal and isolation from ordinary Posts and Pages passed in Chromium. Native authoring, structure and settings suites passed 118, 110 and 41 assertions respectively. |
| Media and settings | PASS. Chromium uploaded a local JPEG through a native Image block. The isolated editor emitted `Document-Isolation-Policy`, created the attachment, sideloaded sizes and finalized it successfully. A separate nonisolated editor upload exercised the server path. Both the Sprint and Step featured image IDs survived reopening. The Branding tab uploaded a separate logo through the native media modal using `async-upload.php`. The logo, featured image and uploaded Image block decoded successfully in the Runner. |
| Registration and member REST | PASS. Native registration passed 279 assertions and member REST passed 120. HTTPS browser checks covered punctuation signup, fresh native sign-in, canonical Ready, and captured native recovery. The Runner completed a Step over REST, saved and exited, then resumed the correct Step at 390 px. |
| Populated WordPress upgrade | PASS. The same installation moved in place from official WordPress 7.1.5 (database revision `61833`) to RC4 via the official ZIP and native database upgrade. Before/after checks matched the Core enrolment and Step progress row digests, InnoDB table definitions and health, Sprint and Step records and metadata, stored settings and version markers. The same signed-in participant resumed the existing in-progress attempt. |
| Repository checks | PASS. Runtime PHPCS, 48 release metadata assertions, 43 JavaScript tests, and the approved ZIP entry and installed-byte comparisons passed. |

RC4 displays inline notices with new markup. The stock browser test looked for
the old `.components-notice__content` class. A local test copy located the same
visible, non-dismissible notice by its text and checked WordPress's notice
store. RC4 also serializes the same allowed `target` and `rel` link attributes
in the opposite order. A local native test copy normalized only this attribute
ordering, then checked the full authored content and link destinations.
Browser evidence compared the rendered structure and attributes. The
temporary harness changes stayed outside the repository.

PHP and browser logs were reviewed. The deliberate database failure fixtures,
offline WordPress update/checksum requests and default-theme iframe style
diagnostic explain the relevant warnings. An initial media assertion sampled a
lazy image before decoding and passed after scrolling and waiting for decode.
The evidence includes `tutorial-notice.png`, `chromium-editor.png`,
`media-editor.png`, `media-branding.png`, `media-rendered.png` and
`media-runner.png`, plus the before/after database digests and browser logs.

## WordPress Plugin Check

Official Plugin Check **2.2.0**, using WP-CLI **3.0.0** with documented runtime
bootstrap, checked the extracted approved Core package under the General,
Plugin Repository, Security and Performance categories. The strict JSON
results were identical under 7.1.5 and 7.2-RC4, with **0 errors and 21 warnings**.
[Plugin Check](https://wordpress.org/plugins/plugin-check/)

| Warnings | Assessment |
| --- | --- |
| 11 direct database parameter warnings | Reviewed the plugin-owned table identifiers and prepared values in Installer, Schema and the progress repositories. The checker flags dynamic identifiers and assembled query fragments. Maintain the supported WordPress floor when reviewing changes to how identifiers are quoted. |
| 10 naming warnings | Three shared `DONOTCACHEPAGE` constants, five intentional calls to WordPress hooks, one dispatch from the plugin's controlled lifecycle event list and one scoped WordPress rendering global. |

The tool did not report an actionable 7.2 release blocker. All warnings remain
visible in the raw results.

## Historical coverage and final stable confirmation

Historical matrices retain their source-specific results for MariaDB/MySQL,
WordPress/PHP floors, other browsers and permissions. The focused RC work
reuses those results. No separate audio/video formats, animated image variants,
other browsers, host cache policy or real mail delivery were exercised for
this RC. [Core acceptance](se-031-4-complete-technical-acceptance.md) ·
[Tutorial candidate](se-030-2-final-tutorial-content.md) ·
[Password acceptance](se-031-4-2-password-compatibility.md)

On the final stable build, confirm exact package and database revisions, then
smoke-test an existing installation upgrade and resume, native editor save and
a local media upload, Tutorial access, fresh signup and native login, and one
Runner completion. Any `Tested up to` update belongs in a separately approved
release-preparation ticket after stable verification.
