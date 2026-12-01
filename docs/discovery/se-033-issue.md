# SE-033 — WordPress 7.2 compatibility

Archived public scope from [issue #44](https://github.com/the1path/sprint-engine/issues/44).

## Baseline and scope

Fetch Core `main` and verify the clean starting reference and installed
runtime. Core includes PR #43 merge `900b33e` and the verified runtime
`cfc66b4`. Use normal feature branches and preserve local work. Coordinate
extension verification privately. Use the latest official WordPress 7.2
release candidate available, or the stable release if published. Record the
exact build and source. Review the 7.2 field guide and its media, editor and
other directly relevant changes.

## Verification

- Use guarded disposable native WordPress installations, one current PHP
  8.3/MariaDB InnoDB environment and Chromium. Reuse prior compatibility
  evidence for the broader matrix.
- Check fresh Core installation and a separate upgrade from WordPress 7.1.5
  with populated synthetic records and settings. Verify owned table health,
  version markers, data and settings retention, and normal resume.
- Check explicit Tutorial installation and administrator-only access, native
  blocks and links, native Sprint/Step editing, first save, Quick Add, order,
  metaboxes, publishing/Launchable, notices, settings and branding.
- Upload a local image through the native editor, verify Sprint and Step
  featured images and the Branding logo picker, and observe client-side
  processing and applicable fallback. Check rendered media and native blocks.
- Check punctuation signup and new-session native login, captured password
  recovery, REST cookie/nonce enforcement, Ready before Start, Runner
  progression, save/resume, responsive layout and private access.
- Test the integrated extension workflows and offline WooCommerce HPOS
  separately. Record unavailable integrations explicitly.
- Inspect logs and browser diagnostics. Run official Plugin Check on packaged
  Core, recording version, categories and actionable results. Isolate confirmed
  compatibility failures for review.

## Handoff

Record the checked refs, packages, environment, outcomes, limits and evidence
in the validation report. Reuse the existing approved ZIPs after verifying
runtime bytes. If no compatibility defect needs a fix, prepare documentation
draft PRs. Final stable verification and any release metadata change require
the later approved release-preparation ticket. Deployments, site changes,
merges and publication are outside this ticket.

[Core validation report](../validation/se-033-wordpress-7-2-compatibility.md)
