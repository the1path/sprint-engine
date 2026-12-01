# Core 0.4.0 release preparation archive

SE-034 prepares the feature-frozen Core **0.4.0** candidate with schema **2**.
The approved WordPress.org listing and current changelog are in [readme.txt](../readme.txt).
The [packaged changelog](../changelog.txt) retains releases 0.3.0 through 0.2.0.
WordPress.org continues to serve Core **0.3.0** while the candidate is reviewed.

- [SE-028](validation/se-028-runner-step-content-hook.md) adds the presentation
  action after authorized, in-progress Step content. [SE-029](validation/se-029-runner-heading-accordion-styles.md)
  corrects Runner heading and native Accordion presentation.
- [SE-030](validation/se-030-first-install-tutorial.md) adds an optional,
  administrator-only Tutorial. SE-030.1 reworked the journey around building a
  separate Sprint, and [SE-030.2](validation/se-030-2-final-tutorial-content.md)
  bundles the final authored six Steps for new explicit installations.
- [SE-031](participant-accounts.md) adds Participant Accounts modes and
  conditional native signup, with explicit administrator confirmation and
  security prerequisites. SE-031.4.1 fixes activation on the affected native
  database versions. SE-031.4.2 resolves the fresh native-login password issue.
  The [merged technical acceptance](validation/se-031-4-complete-technical-acceptance.md)
  and [earlier standalone matrix](validation/se-031-4-final-technical-acceptance.md)
  record the scope and results.
- [SE-032](validation/se-032-settings-organisation.md) organizes Settings into
  General, Participant Accounts and Branding. [SE-033](validation/se-033-wordpress-7-2-compatibility.md)
  verifies WordPress 7.2 RC4 and supports the candidate's Tested up to 7.2 field.

The owner reported passing the final Tutorial reinstall and registration and
participant journey on the installed candidate. The earlier floor findings and
registration retests are documented in the acceptance records above. The
historical Pro History assertion is recorded against both the candidate and
its baseline in the standalone matrix. Licensed commerce and live hosting
checks retain their prior scope. Final stable WordPress 7.2 confirmation is a
separate, pending smoke test.

The [SE-034 validation record](validation/se-034-release-0.4.0.md) covers the
release files, final package checks and manual WordPress.org handoff.
