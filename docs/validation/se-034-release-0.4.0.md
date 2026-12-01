# SE-034 — Core 0.4.0 release candidate

1 December 2026. Core **0.4.0** is prepared for owner review. WordPress.org
continues to serve **0.3.0**. Core retains schema **2**, WordPress **6.0+**
and PHP **8.0+**. [Issue #46](https://github.com/the1path/sprint-engine/issues/46) ·
[Plugin listing](https://wordpress.org/plugins/sprint-engine/)

## Acceptance reused for this release

The owner reported passing the final Tutorial reinstall and registration and
participant journey on the installed candidate. The prior records cover
[merged technical acceptance](se-031-4-complete-technical-acceptance.md),
[Tutorial content and behavior](se-030-2-final-tutorial-content.md),
[native password compatibility](se-031-4-2-password-compatibility.md), and
[WordPress 7.2 RC4 compatibility](se-033-wordpress-7-2-compatibility.md).
The WordPress.org developer FAQ permits `Tested up to: 7.2` after successful
testing on its release candidate. Final stable WordPress 7.2 still needs a
short smoke after release. Licensed commerce and live hosting checks were
outside this release validation. [WordPress.org developer FAQ](https://developer.wordpress.org/plugins/wordpress-org/plugin-developer-faq/#what-version-of-wordpress-should-the-tested-up-to-value-be)

## Package and listing

| Item | Value |
| --- | --- |
| Fetched `main` | `a26ea765561aceb282e18e5852775a740443d5d2` |
| Package source commit | `dc03491472d8c82ad7494fab5249b470732aaa7e` |
| Installation ZIP | `dist/sprint-engine-0.4.0.zip` |
| Built in UTC | `2026-12-01T19:53:17.4361145Z` |
| Size and entries | 590,446 bytes, 97 files in `sprint-engine/` |
| SHA-256 | `8a4403f66e06e15d34e0513391c8defea30c8733cc7362598e9dd4c4f241a91c` |

Compared with the approved runtime at `cfc66b435d1aaf75c619dcf375a3d076be08ed07`,
`sprint-engine.php` changes the version in its header and constant, `readme.txt`
contains the approved listing, and `changelog.txt` adds the packaged history.
The other 94 distributed files match the approved Git bytes. The version
constant supplies existing version-based cache keys. Composer and JavaScript
have no release version fields to update. All 97 paths and bytes matched the
committed allowlist, ZIP extraction and both test installations. The package
contains no directory screenshots or development files.

The approved text is byte-identical to the supplied files. The 9,936-byte
readme keeps the established short description, tagline, tags and Coming Soon
Pro section. The separate changelog retains all earlier public entries
verbatim. The 291-character Upgrade Notice preserves the pre-0.3.0 expected
attempt ID requirement for Complete Step and Restart. See the [migration guide](../migration-0.3.0.md).

The separate handoff folder is `dist/sprint-engine-0.4.0-wordpress-org-assets/`.
Its PNGs match the supplied bytes. Visual inspection and PNG chunk inspection
found no private site, domain or account information. The existing screenshot
captions 1–5 and SVN banners and icons are retained.

| Filename | Dimensions | Caption heading | SHA-256 |
| --- | --- | --- | --- |
| `screenshot-6.png` | 915 × 930 | Welcome new participants. | `c36bc3d6181feffe1e777baae4684701a85724742984ebeb92afcca9868b5a34` |
| `screenshot-7.png` | 772 × 1255 | Learn by doing. | `886d28b38c13303bcd9ea1c55936caf4026e5d1227b20869928e03d4431277b0` |

## Focused checks

Two guarded loopback installations used official WordPress **7.2-RC4**
(database revision **64486**), PHP **8.3.36**, native mysqli and MariaDB
**10.11.11** with InnoDB and a non-default prefix. The fresh browser site
used local HTTPS and Chromium. WordPress outbound requests were blocked and
mail was intercepted locally.

| Check | Result |
| --- | --- |
| Release metadata and packaging | PASS. `php tests/release.php`, `php tools/package.php` and `php tests/package.php`. An independent Git allowlist and byte comparison checked the ZIP, extracted files and both installations. |
| Static checks | PASS. PHP lint on 110 tracked PHP files and runtime PHPCS. |
| WordPress.org readme | PASS. The [online validator](https://wordpress.org/plugins/developers/readme-validator/) returned only the informational note about the absent donate link. The [Directory parser](https://meta.svn.wordpress.org/sites/trunk/wordpress.org/public_html/wp-content/plugins/plugin-directory/readme/class-parser.php) rendered the description, ordered installation steps, 12 FAQs, seven captions, privacy text, changelog and verbatim Upgrade Notice without warnings. The public listing and native update notice can be checked after publication. |
| WordPress Plugin Check | PASS. Official Plugin Check **2.2.0** via WP-CLI **3.0.0**, runtime bootstrap enabled, used General, Plugin Repository, Security and Performance. The final package returned **0 errors and 21 warnings**, matching the [SE-033 breakdown](se-033-wordpress-7-2-compatibility.md#wordpress-plugin-check). The 11 SQL parameter warnings concern the reviewed owned-table queries. The 10 naming warnings cover three shared constants, five WordPress hooks, one controlled dynamic hook and one scoped rendering global. |
| Fresh activation | PASS. The final ZIP activated with version and schema markers `0.4.0` / `2`, the explicit welcome choice, zero sample Sprints or Steps, and participant registration and native form closure inactive. |
| Fresh Tutorial and account smoke | PASS. A native administrator installed the six-Step Tutorial from Welcome and advanced to Step 2 in the Runner. After explicit configuration in Participant Accounts, browser signup reached canonical Ready. An independent native login accepted the same punctuation and Unicode password and the member advanced through the real Runner. The member received HTTP 403 when opening the administrator-only Tutorial. |
| Published 0.3.0 upgrade | PASS. Activated the [WordPress.org 0.3.0 ZIP](https://downloads.wordpress.org/plugin/sprint-engine.0.3.0.zip), created a real Sprint with two published Steps and non-default branding, and completed the first Step as a Subscriber. `Plugin_Upgrader` replaced the active package through WordPress's background-update path using the final ZIP. The next request recorded version `0.4.0` and schema `2`. Sprint and Step records, metadata, settings, enrolments, progress rows and both InnoDB definitions matched before and after. The existing member resumed Step 2 in Chromium. The upgrade created no Tutorial or first-install prompt, enabled no account policy, and preserved the existing native registration form. |

The published 0.3.0 input ZIP SHA-256 was
`3e2cd44c53f71f2a677e198d0c71640e79921090bb84c8662d20bb575562e8bc`.
The matching before and after database snapshot SHA-256 was
`f2117dc257152501850bbb4971db5e39f830a1124f0f4aa0cf424d0245370236`.

## Manual WordPress.org handoff after approval

1. Verify the installation ZIP and asset hashes above. Extract the ZIP and
   mirror the contents of `sprint-engine/` into SVN `trunk/`. Review additions
   and removals against the package allowlist, including `changelog.txt`.
2. Copy the reviewed `trunk/` to `tags/0.4.0/` using SVN and verify both trees
   have plugin header and Stable tag `0.4.0` and Tested up to `7.2`.
3. Add `assets/screenshot-6.png` and `assets/screenshot-7.png` to top-level SVN
   `assets/`. Set `svn:mime-type` to `image/png` for both. Review `svn status`
   and `svn diff` and preserve screenshots 1–5, banners and icons.
4. After approval, commit the reviewed SVN changes and confirm the release in
   WordPress.org Release Management if confirmation is enabled.
5. After propagation, verify the directory version and listing, screenshot
   order, downloaded package paths and file bytes, and the WordPress update
   offer and notice from 0.3.0. The server-generated ZIP can have a different
   container hash. Confirm the short smoke against final stable WordPress 7.2
   when that version is available.

[SVN handbook](https://developer.wordpress.org/plugins/wordpress-org/how-to-use-subversion/) ·
[Directory assets](https://developer.wordpress.org/plugins/wordpress-org/plugin-assets/) ·
[Release confirmation](https://developer.wordpress.org/plugins/wordpress-org/release-confirmation-emails/)
