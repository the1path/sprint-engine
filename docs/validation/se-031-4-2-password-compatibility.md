# SE-031.4.2 — Native Registration Password Compatibility

30 November 2026. [Issue #39](https://github.com/the1path/sprint-engine/issues/39)
and its [archived body](../discovery/se-031-4-2-issue.md). The branch starts at
merged [PR #38](https://github.com/the1path/sprint-engine/pull/38),
17d55b778b46b38052da5702d50897a0ccab5a2a, which includes the installer fix
af691bec2566b090f482eee68923da3bad13ce49. Core stays at 0.3.0 with schema 2,
WordPress 6.0 and PHP 8.0 floors. This is an unreleased review candidate.

## Reproduction and native contract

Before editing, we extracted the runtime at af691bec2566b090f482eee68923da3bad13ce49
into guarded TLS WordPress fixtures on MariaDB 10.11.11. That runtime is identical
to the one in the documentation-only PR #38 merge. We used Chromium with fresh
cookie contexts, synthetic accounts and local captured mail.

| Old runtime password input | Embedded signup | Fresh native browser login |
| --- | --- | --- |
| Ordinary, or internal spaces with Unicode | 303 to canonical Ready | 302 to canonical Ready |
| Apostrophe, double quote, single backslash, repeated/trailing backslashes or mixed Unicode and punctuation | 303 to canonical Ready | 200, incorrect password |
| Punctuation at 4,096 native bytes or 4,096 literal bytes | 303 to canonical Ready | 200, incorrect password |

All nine inputs per lane verified against their literal input in the old stored
hash. The mixed case also verified native logout. Recovery through the native
lost-password and reset forms let the same account sign in by email and username
using a new mixed password on both stacks. WooCommerce 11.3.1 My Account accepted
that recovered password on the current stack and rejected an incorrect one.

WordPress 6.0 and 7.1.5 slash POST data in _wp_magic_quotes_. Native
_wp-login.php_ calls _wp_signon_ with no credential array, so _wp_signon_
reads the already slashed _pwd_. An explicit credential array is passed through
to native authentication as supplied. _wp_insert_user_ hashes its supplied
password when creating a user. The two APIs therefore only agree if Core
supplies the same bytes at each boundary. WooCommerce 11.3.1's
_WC_Form_Handler::process_login_ explicitly supplies its already slashed POST
password to _wp_signon_. [WordPress sign-on code](https://developer.wordpress.org/reference/functions/wp_signon/).

Native web reset trims the slashed _pass1_ and sends it through _reset_password_
to _wp_set_password_. Direct programmatic password setters hash the value passed
by their caller. WordPress's standard self-registration generates a password.
The native administrator user-edit handler separately disallows literal
backslashes. Its rule does not apply to the native recovery form.

The two default native hashers, phpass on WP 6.0 and prehashed bcrypt on WP 7.1.5,
accepted a 4,096-byte native representation and refused a 4,097-byte one at
creation and verification. A 4,096-byte literal with one apostrophe fits the
old literal policy and HTTP request bounds but expands to 4,097 bytes. This was
reported to the owner before implementing the field error for that case.

## Change and recovery

_Input::validate_ keeps the existing literal checks for the 12 Unicode character
minimum, UTF-8, control characters, surrounding whitespace and 4,096 literal
bytes. It then applies _wp_slash_ once. If the result exceeds 4,096 bytes the
form returns a password field error through the same reservation and errors
path. Otherwise that request-local result feeds native insertion, the
pre-insert and readback password proofs, and explicit automatic _wp_signon_.
The form never silently shortens passwords. Replay, rate, locks, Subscriber
capabilities, eligibility, authentication hooks, receipts and explicit Start
are still enforced at their existing boundaries.

An affected user of an earlier candidate can use the site's native **Forgotten
your password?** form, choose a new password and sign in to the same account.
Core performs no account migration or reset. Administrators should use
native recovery for passwords with backslashes because the native admin editor
can reject them.

## Focused execution

MariaDB 10.11.11 on WP 6.0/PHP 8.0.30 and WP 7.1.5/PHP 8.3.36, using the
packaged candidate with guarded database and browser fixtures.

| Checks | Floor | Current |
| --- | --- | --- |
| Native registration, password and security integration | 279 | 279 |
| Username / database and connection / restricted storage | 33 / 48 / 4 | 33 / 48 / 4 |
| Participant access | 289 | 289 |
| Existing browser registration, native Two Factor and fault/denial paths | 99 | 99 |
| Browser request and receipt boundaries | 11 | 11 |
| Focused native password journeys | 212 | 248, including WooCommerce 11.3.1 |
| Focused integrated Pro open Sprint journey | Outside this focused lane | 24 |

The two insertion guards were exercised against a hash of the literal rather
than the expected representation. The pre-insert guard refuses creation and
the readback guard retains the account without authorizing sign-in. Wrong
passwords are compared at valid lengths, including a changed tail byte at the
native hash limit. The existing replay, concurrency and storage tests retain
their assertions. PHPCS, PHP floor/current lint, browser JavaScript syntax,
four registration JavaScript tests, release metadata and the 96-entry package
passed. The final ZIP is verified against the exact runtime files used in both
lanes. Build metadata is recorded with the draft PR.

Chrome 158.0.8127.37 ran the focused journeys against loopback TLS. Existing
browser tests exercised native Two Factor 0.9.1 at the floor and 0.17.0 on the
current stack. The new test checks canonical redirects, independent login
contexts, native logout and recovery, and an exact progress snapshot before
Start. After a participant resets their password, resume allows only the
expected activity timestamp updates on the same attempt. The test checks
responses and the disposable PHP and TLS logs for submitted passwords.
The integrated run uses Pro's own classifier and existing access policy. The
legacy test classifier is disabled because Core requires one classifier for a
known-open result.

For reproduction, use the
[guarded native registration fixture](se-031-3-native-registration.md#reproduction)
and run _node tests/browser/participant-registration-passwords.cjs_. The suite
uses actual native WordPress forms, browser sign-in and native recovery mail.
Set _SE_TEST_WOO_ACCOUNT_URL_ to the same-origin My Account fixture to exercise its
native login. Set _SE_TEST_PASSWORD_PRO=yes_ separately to run the short Pro
journey with an installed Pro build that supplies its own classifier.
Use _SE_TEST_PASSWORD_LOGS_ with a JSON array of disposable server log paths if
available. The diagnostic output contains scenario names and assertion counts.

## Acceptance still open

Before approval, use the exact candidate to sign up, sign out, sign in via
the intended WordPress and WooCommerce paths, recover a synthetic affected
account and explicitly Start and resume its Sprint. Exercise the intended MFA,
host and commerce configuration. The previously interrupted paid/revoked HTTP
and same-session resource checks remain part of later integrated acceptance.
The [consolidated standalone record](se-031-4-final-technical-acceptance.md)
keeps the old failure as historical evidence.

This follow-up focuses on native password compatibility, so the installer and
comprehensive matrices were not repeated. MySQL was not re-run because the
candidate changes credential representation before native PHP hashing and leaves
the tested storage boundary intact. Production hosting, real delivery and live
commerce, other hash providers, and full Pro regression remain outside the
executed scope. Pro History and floor Journey findings remain separate.
