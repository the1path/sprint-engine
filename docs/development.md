# Sprint Engine development guide

As of 18 November 2026, [WordPress.org](https://wordpress.org/plugins/sprint-engine/)
serves Core **0.3.0** with schema **2**. See the [migration guide](migration-0.3.0.md) for
the breaking Complete Step and Restart request changes and the
[historical SE-026.1 validation record](validation/se-026-1-release-0.3.0.md).
This source prepares Core **0.4.0** for review. It includes the optional Tutorial,
Participant Accounts and the Runner presentation changes below and retains
schema **2**. See the [SE-034 release record](validation/se-034-release-0.4.0.md).

Start with the [documentation index](README.md) for architecture and validation
records. The [contribution guide](../CONTRIBUTING.md) covers focused issues and
pull requests. See [0.2.2 release validation](validation/release-0.2.2.md) for
historical package evidence and the WordPress.org SVN manifest.

## Author a linear Sprint

### Participant Accounts and native registration (SE-031, Core 0.4.0 candidate)

The merged [discovery](discovery/se-031-participant-registration.md) and
[security spike](discovery/se-031-1-registration-spike.md) underlie SE-031.2/3.
Sprints → Settings → Participant Accounts offers built-in, existing-provider and
invitation modes. Unset retains native redirect/public-gate behaviour. Built-in
needs a deliberate operator security confirmation plus objective HTTPS, native
registration/Subscriber, single-site and atomic-store checks. Old pending
preferences cannot silently enable accounts or native-form closure.

SE-031.3.1 polishes only new-account login generation and registration/confirmation
presentation. Readable name-derived logins retain native validation and bounded,
uncached collision checks under the existing mutex, including a final identity
check before insertion. Existing identities and all transaction/replay/authentication
contracts remain. Responsive names, optional local-only password visibility and
explicit confirmation grouping preserve no-JS flows. See the
[issue archive](discovery/se-031-3-1-issue.md) and
[validation/owner retest record](validation/se-031-3-1-registration-polish.md).

Eligible known-open guests receive required first name, last name, email and
password in the existing branded Runner. Native validation/insertion and
`wp_signon()` preserve native policy. A fresh authenticated canonical request
rechecks actual access before Ready; account creation never creates an attempt or
starts the Sprint. Existing members use native/provider sign-in and reset.
Unknown/restricted/tutorial/unavailable content never promises signup. Old Pro
without a classifier remains neutral and needs no coordinated update.

The optional checkbox closes only the resolved native register action while
explicitly confirmed valid built-in configuration is in force. Deactivation,
mode changes and structural invalidation revoke live confirmation and restore
native WP policy; transient rate/lock/capacity failures do not open an abuse
bypass. See the [current accounts/lifecycle/extension contract](participant-accounts.md),
[operator guide](participant-registration-security.md) and
[SE-031.3 validation](validation/se-031-3-native-registration.md). The historical
[SE-031.2 validation](validation/se-031-2-participant-access.md) records that
settings-only slice before account creation was authorised.

Provider hints still encode the canonical URL as one query value, preserving
percent-encoded international slugs, subdirectory homes and existing queries.
Member/progress/REST authority, public hooks, version, schema and routes retain
their existing contracts. SE-032 organises the existing settings into native
General, Participant Accounts and Branding tabs. The owner passed the SE-032
staging settings checks. [Settings validation](validation/se-032-settings-organisation.md).

The merged SE-031.4.1 installer fix addresses fresh WP 6.0/MySQL 8 activation
through metadata-driven owned SQL and strict live schema verification.
SE-031.4 verified repeat installation, migration, permissions, retention and
registration on the pinned candidate, including current and floor MariaDB and
targeted MySQL. The consolidated run found that fresh native browser login
rejected some passwords accepted by embedded signup. SE-031.4.2 uses the exact
WordPress login representation for new account insertion, verification and
automatic sign-in. Both the literal and native representations must fit 4,096
bytes. Use native password recovery for affected accounts from older candidates.
The merged candidate passed the focused native logout and fresh sign-in
retest, preserving canonical Ready before Start. The owner reported acceptance
of the registration and participant journey on the installed candidate. Live
hosting and licensed commerce checks remain outside the SE-034 evidence.
[Installer fix](validation/se-031-4-1-installer-compatibility.md),
[historical standalone validation](validation/se-031-4-final-technical-acceptance.md),
[focused password validation](validation/se-031-4-2-password-compatibility.md),
[merged-candidate validation](validation/se-031-4-complete-technical-acceptance.md).

### Optional Tutorial Sprint (SE-030, Core 0.4.0 candidate)

After the first successful site-level installation, administrators get a compact
notice linking to **Sprints → Welcome**. Choose **Install Tutorial Sprint** or
**I know how to use Sprint Engine**. Activation, upgrades and page views never
create sample content. An existing installation is detected from version/schema
options, existing Sprint/Step content or owned tables; an upgrade gets no welcome
prompt. The per-site choice survives reactivation and updates.

**Sprints → Settings → General → Tutorial Sprint** also provides explicit opt-in after a
skip, **Open Tutorial Sprint** using its current canonical Runner URL, and an
editor link. SE-030.2 bundles the owner's saved Tutorial and six native-block
Steps for planning, building, publishing and experiencing a first Sprint. Keep the
tutorial in one tab while building the new Sprint in another. The WordPress admin,
Add New Sprint and My Sprints links use the destination installation's paths and
retain their authored new-tab labels and attributes. The saved completion message
is supplied as plain text, with no CTA. Completing the tutorial does not
programmatically validate the Sprint being built.

The supplied Sprint and Steps are published/passwordless and pass normal
StructureManager, Meta and Availability validation. Only a signed-in user with
effective `manage_options` can run the tutorial. Core applies that special policy
after external access filters, including Pro grants/denials; ordinary Sprints
keep their normal access rules. A persistent editor notice and native Sprint-list
label identify the example. Its protected marker is independent of its name/slug
and is never an editable authoring field. See the
[Core/PRO-018 marker contract](tutorial-marker-contract.md).

Repeated/concurrent installs reuse the same identity. Installation composes normal
Quick Add and metadata operations inside one content transaction, with a locked
non-autoloaded option row serializing requests. WordPress `posts`, `postmeta` and
`options` must support transactions (InnoDB on MySQL/MariaDB). Ordinary structure
operations retain their existing `posts`/`postmeta` requirement. No table/schema
change or lease timeout is introduced. Do not call this internal installer from
an already-open external/progress transaction.

A failure rolls back authored posts, metadata and the installation decision. Retry
from Settings; the lock row may remain at zero but is not an installed tutorial.
Existing canonical marked content is reused without replacing edits; ambiguous
markers/identity are refused. Trash restoration is explicit and reuses content
and Steps, restoring prior publication when appropriate. An intentionally edited
draft/unready example is linked for editing rather than overwritten. Permanently
deleting the Sprint permits a new explicit install; normal Core retention keeps
its separately authored Step posts and historical attempts. Manage those old
Steps in the native Sprint Steps list if they are no longer wanted.

Bundled copy changes apply only to a newly installed tutorial. Use a fresh
disposable site to review SE-030.2, or follow the backed-up, explicit
deletion/reinstall instructions in the original validation record.

See [SE-030 validation](validation/se-030-first-install-tutorial.md) for failure
guarantees, reproducible checks, limitations and the owner staging checklist.
See [SE-030.2 validation](validation/se-030-2-final-tutorial-content.md) for the
source comparison and focused WordPress editor and Runner checks.

### Native authoring workflow

The main Sprint editor content is the introduction shown **before Start Sprint**;
an excerpt, when supplied, takes precedence. Your first Step normally contains
the first piece of work, not another welcome. **Sprint setup** explains this and
shows a saved-state checklist; save and reload to refresh it.

1. Create and save a Sprint using its native title, overview, excerpt and image.
   Sprint Structure is visible but disabled until saved. In Gutenberg, the first
   successful explicit save activates it automatically without a browser refresh.
2. In **Sprint structure**, enter a title and click **Add Step**. Each new Step
   is a draft assigned to this Sprint and appended to its saved order. Repeat
   to create the whole Sprint without leaving the editor.
3. Drag the handles or use **Move Step up/down**, then click **Save order**.
   Positions, next-Step links, the start Step and the terminal Step are calculated
   and saved together. The list shows stage/mode, Start/Final and calculated links.
   Save pending reorder changes before using Quick Add or Trash.
4. Use each Step's **Edit** link to add Gutenberg content, stage, optional minutes
   and Content/Task mode. Position and Next Step are read-only. Changing the parent
   Sprint in this metabox appends the Step to the destination and rebuilds both
   lists. Reload after saving to see the calculated values. Publish every Step;
   the Structure list shows WordPress status badges and one unpublished count.
5. Enable **Launchable** and save the Sprint when its complete chain is valid and
   every associated active Step is Published. Draft, Pending, Private and Scheduled
   Steps can be ordered but block launch and member access until published.
   The start Step is automatically the first Step; there is no manual selector.

Stage Label is free text with optional phase suggestions. Save a Step, then use
**Back to Sprint** to return to its parent editor. The native **Sprint Steps**
list shows Parent Sprint and Stage, and can be filtered by Sprint.

Sprint **Estimated duration** accepts a positive value with up to two decimals
and Minutes, Hours or Days. It is presentation metadata, not an active-work-time
conversion. Existing minute values remain minutes until edited. Clearing the
new field also retires old Sprint minute metadata. Step estimates use positive
whole minutes; blank removes the estimate. Invalid input such as `4-6`, `60 mins`
or zero retains the previous saved estimate and produces a validation notice.

Each Structure row offers **Trash** as a red text action, with confirmation. It moves the Step to
WordPress Trash and rebuilds the remaining order, start and final links together.
The last removal also clears Launchable. Restoring the Step retains its authored
content and images but leaves it unassigned; progress history is never deleted.
WordPress Trash must be enabled. Save any pending reorder before removing a Step.

Use native **Featured Image** on either editor: the Sprint image appears on Start
and Completion; a Step image appears only on that Step. A Step without an image
has no banner or Sprint-image fallback. Banners respect attachment alt text and
Runner corners, crop to 16:7 (16:10 on narrow screens), and require no custom upload
control. See [se-010 validation](validation/se-010.md) for validation and target host checks.

In **Completion screen**, optionally enter a plain multiline message and a CTA
label plus full HTTP(S) URL. Both CTA fields are required to show the button.
Clear both to remove it. An incomplete or invalid replacement retains the previous
CTA and produces a validation notice.
Blank messages retain “You have completed this Sprint. Your progress is saved.”
Completion text does not execute HTML, shortcodes or embeds. The CTA is a normal
link; Back to My Sprints stays available and progress remains completed.
See [se-009 validation](validation/se-009.md) for verification and deferred product ideas.

Structure operations save immediately through authenticated admin AJAX, separately
from Gutenberg's normal content/metabox save. Watch the local success/error message.
Stale browser lists, omitted/duplicate/foreign Steps and invalid IDs are rejected.
After an error or uncertain connection failure, reload before retrying. Deleted
or Steps trashed outside the Structure Manager may leave stale links; review the remaining list and **Save order**
to repair it. An empty saved order clears start and launchable.

Invalid duration, Step minutes and CTA input now shows inline feedback immediately.
Gutenberg manual saving is locked until all known invalid fields are corrected,
with one editor notice and accessible field descriptions. Open Meta Boxes to see
the affected controls. Classic Editor uses the same validation with a submit guard.
Server validation still retains previous metadata when JavaScript is bypassed;
the next visible editor load maps that error to its field. Invalid native REST
metadata requests receive HTTP 400 before content or metadata is written.
See [se-010-2 validation](validation/se-010-2.md) for feedback behaviour, verification and remaining target host checks, and [se-010-1 validation](validation/se-010-1.md) for the server rules.
Invalid branding replacements also retain previous safe values
and show Settings API errors; only a valid zero intentionally removes a logo.
Moving a Step through its metabox repairs the source and destination in one
transaction. Removing the last Step clears the source Sprint's launchable flag.

The protected `_sprint_engine_*` metadata keys and representation decisions are documented
in [se-002 validation](validation/se-002.md), with workflow changes in [se-002-1 validation](validation/se-002-1.md).
Native REST metadata remains available in `context=edit` to administrators for
compatibility. PHP linear-authoring callers should use `Content\StructureManager`
(`apply_linear_order`, `quick_add`, `save_step`). Order is the authoring input;
explicit position/next/start metadata remains the stored representation.
`Content\Meta::save()` and the native editor REST API retain their SE-002 field
validation and require a complete ordered chain with every active Step Published
when setting launchable. Changing a Step back to an unpublished status blocks
Runner, Dashboard and member REST operations without deleting attempts/progress;
republishing restores availability. Publication changes do not alter structure.
Direct WordPress metadata calls remain trusted persistence APIs, not a relationship
validation boundary. Member writes use the separate SE-005 routes.

## Internal progress service

After WordPress loads the plugin, instantiate `ThePath\SprintEngine\Progress\ProgressService`.
Its methods return canonical state arrays or a safe `WP_Error`:

```php
$progress = new \ThePath\SprintEngine\Progress\ProgressService();
$state = $progress->start_sprint( $user_id, $sprint_id );
$state = $progress->get_state( $user_id, $sprint_id );
$state = $progress->complete_step( $user_id, $sprint_id, $step_id, $rendered_attempt_id );
$state = $progress->get_progress( $user_id, $sprint_id );
$state = $progress->resume_sprint( $user_id, $sprint_id );
$state = $progress->restart_sprint( $user_id, $sprint_id, $rendered_attempt_id );
```

This is an internal application API. Member callers must authenticate,
authorize through AccessManager and bind the user ID to the authenticated member
before invoking it. SE-003 checks data integrity and existence, not entitlements.
For member mutations, the optional second constructor argument is a guard callable
`function ( $user, $sprint )` returning exact `true` or a safe `WP_Error`. Core REST
uses it to repeat authentication/nonce, AccessManager and Availability checks after
the existing transaction lock is acquired and caches are cleared. Trusted direct
PHP callers remain responsible for their own member policy. No Pro dependency is
needed to use this seam.

Start requires a launchable, valid linear Sprint. Repeated starts and completed
Step retries preserve progress/timestamps and do not repeat transition hooks.
The validated runtime chain follows explicit links. Reads do not create or repair
progress; resume selects the earliest incomplete Step in that current chain,
including when the stored pointer is still a valid but later incomplete Step.
Broken links require an author to review and Save order.
Removed-Step history is retained. In-progress and completed Sprints can be restarted
explicitly. Complete and Restart require the attempt ID captured when rendering;
omitting it fails closed. Never replace a missing rendered identity by looking up
the latest attempt immediately before a member write.

State contains status, Sprint/current Step IDs, attempt_id and attempt_number,
completed/total valid Step counts,
percentage and UTC start/activity/completion times. The service owns its database
transaction; do not call it inside an existing transaction. It requires InnoDB
content and progress tables on MySQL/MariaDB (official SQLite integration is
supported for local checks), serializes on the Sprint row, and fires the four
specified lifecycle actions only after commit. See [se-003 validation](validation/se-003.md)
for API behaviour, recovery limits, concurrency and event-delivery assumptions.

### Safe Step change recovery (SE-020)

For the canonical in-progress attempt, the next requirement is the **earliest Step
in the currently validated explicit chain absent from that user's completed IDs
for the same Sprint and attempt**. Insertions, reorderings, removals, trash and
parent moves do not create a new attempt or rewrite historical progress. Completion
counts intersect stored completed IDs with current required IDs; detached/removed
rows stay stored with their original timestamps but no longer inflate percentages.

Runner entry calls `resume_sprint()` before displaying instructional content. Under
the existing Sprint-row lock it corrects a differing pointer, updates UTC activity,
and starts the selected Step only if no row exists. Re-entering a visited incomplete
Step retains its original start time and emits no duplicate start event. A completed
attempt remains completed after structural edits; historical restarted attempts
are never selected for recovery. If every required Step is already completed,
explicit resume retains the existing completion repair, preserving an existing
completion timestamp and emitting completion only when appropriate. `get_state()`,
`get_progress()`, `get_attempt_history()` and Dashboard reads never perform recovery.

New completions require both the stored pointer and earliest outstanding requirement
to equal the submitted Step, as well as the SE-019 rendered `expected_attempt_id`
matching the latest attempt. An old tab completing a still-valid Step after earlier
work is inserted/reordered receives the existing safe HTTP 409/reload response,
with no progress writes or lifecycle events. Reloading the canonical Runner recovers
the participant's position. After an authorized completion the service selects the
earliest remaining requirement, skipping completed Steps wherever they now appear.
The last outstanding requirement can finish the Sprint even when completed Steps
follow it in the revised chain. A retry of a valid already-persisted completion
returns canonical state without repairing the pointer or advancing through new work.
Removed/foreign Steps and superseded attempt identities still fail closed.

Recovery requires a valid nonempty chain; it never repairs authoring metadata or
guesses order from malformed links. Member Runner/REST boundaries retain publication,
password, Launchable, access, authentication and required-Step readiness checks.
Runner's default service now repeats its member boundary under the lock, as REST
already does, so a change between preflight and mutation cannot bypass it. Trusted
PHP service callers retain their existing responsibility for member policy, including
supplying the optional locked mutation guard; the service does not add entitlements
or change its existing draft-content internal API contract.

The existing public method signatures, REST routes, attempt-history payload and
lifecycle hook arguments are unchanged. Step completion, pointer update, Step entry
and finish remain one transaction, serialized with StructureManager and SE-019
restart. Events fire only after commit. No schema, version, migration, snapshot,
new persisted state or Pro dependency is introduced. See [SE-020 validation](validation/se-020.md)
for executed Core/Pro checks and backend limitations.

## Attempts and restart (SE-012)

### Read-only attempt history (SE-016, Core 0.2.1)

`ProgressService::get_attempt_history( $user, $sprint = null )` returns an array
of canonical persisted Core attempts, or a safe `WP_Error`. It accepts an existing
positive integer user ID (or decimal string); an optional Sprint filter must be
a positive ID whose current post has type `sprint_engine_sprint`. Draft, private,
trashed and unlaunchable Sprints are accepted. A deleted or wrong-type post cannot
be identified as a supplied Sprint filter and returns `sprint_engine_progress_sprint`.
Invalid/missing users return `sprint_engine_progress_user`. Incomplete schema or
database failures return `sprint_engine_progress_persistence` without SQL details.
An existing user with no positive-number attempts receives an empty array.

**MEMBER-FACING CALLERS MUST APPLY THEIR OWN AUTHORIZATION POLICY.** Bind the user
ID to the authenticated member and authorize any member-facing use through the
existing AccessManager boundary as appropriate to your policy. This trusted PHP
API checks user existence/data identity, not commercial access or entitlements;
it does not call AccessManager and is not a REST endpoint.

Each record contains exactly `attempt_id`, `sprint_id`, `attempt_number`, `status`,
`current_step_id`, `started_at`, `last_activity_at`, `completed_at`, `created_at`,
and `updated_at`. Numeric IDs/attempt numbers are integers; a null current pointer
remains null. Stored status, pointers (including stale pointers), and UTC datetime
strings/null timestamps are preserved without repair. No `user_id`, Step content,
completion counts, SQL or repository internals are exposed.
SE-019 adds the explicit historical status `restarted` for superseded unfinished
attempts, alongside `not_started`, `in_progress` and `completed`. A restarted attempt
is permanently read-only, neither active nor completed; its original pointer and
timestamps (including null `completed_at`) are preserved. History still returns
all owned attempts. Core supplies no History interface or content snapshots.

With a Sprint filter, ordering is `attempt_number DESC`, then `attempt_id DESC`.
Global ordering is `sprint_id ASC`, then the same descending attempt order.
Only positive attempt numbers are included. The global call retains persisted
Sprint IDs whose posts have been deleted or trashed; consumers must safely handle
missing current content. Present Step order/content, missing blocks, launchability,
broken chains or stale pointers do not affect history reads. This is attempt
metadata, not historical content snapshots or per-Step reconstruction.

Each call uses one prepared enrolment SELECT with user and optional Sprint filters
at SQL level. It never joins current posts, queries Step progress, invokes the
lifecycle transaction/clock/actions, creates enrolments, repairs state, or writes
INSERT/UPDATE/DELETE. No persistent cache, transients, options or migration are added.
See [the SE-016 API validation record](validation/se-016.md).

### Existing attempt lifecycle

Each enrolment row is a stable attempt ID. The highest positive attempt_number
for a user/Sprint is the canonical runtime attempt; every Step query is scoped to
that attempt. Schema 2 adds attempt_number with DEFAULT 1 to both tables and
replaces lifetime unique keys with attempt-aware keys. Existing progress becomes
Attempt 1 without resetting IDs, pointers, status or timestamps. Installation
verifies schema and indexes before advancing the version; failed/partial DDL can
be retried and progress operations fail safely while installation is incomplete.

The corrected pre-release schema-1 baseline uses `sprint_engine_enrolments` and
`sprint_engine_step_progress` under the site's database prefix. These corrected
tables upgrade in place. Existing pre-release corrected-0.1 installations remain
supported by the schema-2 migration. Obsolete private `se_*` tables are not migrated.
Prior manual MySQL and lifecycle evidence is recorded in SE-012/SE-013.
That clean-install evidence does not establish real-backend schema-1 migration coverage.

Start stays idempotent even after completion. Restart is a separate operation:
POST /wp-json/sprint-engine/v1/sprints/{id}/restart, authenticated with the REST
nonce and authorized through AccessManager. A completed or in-progress attempt creates Attempt
N+1 under the existing Sprint lock, immediately at the current first Step with
zero completions. Completed attempts stay untouched. An unfinished source changes
only status to `restarted`; every source ID, timestamp, pointer and Step row stays
intact. Source transition, replacement insert and first-Step insert commit together
or all roll back. Supersession emits no Sprint-completed action or completion time.

**SE-019 transport change in the 0.3.0 candidate.** Both Restart and Step Complete
POST bodies must supply `expected_attempt_id`, a positive integer or decimal string
from the rendered Runner/Dashboard. This is a precondition, never a client-selected
new attempt ID or attempt number. The service compares it with the latest owned
attempt ID **inside** the transaction. Missing/malformed identity returns HTTP 400;
a valid stale/foreign identity returns HTTP 409 without writes or events. Repeated
requests for a superseded source always conflict, including network retries and
same-Step stale completion. The first committed restart wins; the Sprint lock and
attempt-aware unique keys serialize concurrent restart/completion. A completion
that wins first remains in its source attempt; a restart that wins first makes the
old completion stale. Start's contract is unchanged. All owned Core callers include
the rendered identity; no legacy fallback resolves latest for an unbound write.
Nonce, current-member binding, access, Step membership/order, safe errors and private
no-store responses remain mandatory. Reload to resolve conflicts or lost responses.

The completed Runner retains its message, optional CTA and Back to My Sprints, with a
secondary Restart Sprint button. Native confirmation explains retained history;
cancel sends no request. Success reloads the same canonical URL. Start, Complete
and Restart responses include attempt_id and attempt_number, allocated server-side.
The four lifecycle actions keep their leading user/Sprint(/Step) arguments and
append attempt_id, attempt_number after successful commit. Existing listeners
accepting fewer arguments remain compatible.

The in-progress Runner places Restart Sprint beside Save & Exit. Its modal dialog
explains starting at Step 1, retained History, read-only superseded work and loss of
unsaved responses, with Cancel and Restart actions. Escape/Cancel send no request;
Cancel receives initial focus. Restart and completion share one pending guard, with
distinct controls. Success returns to the canonical Runner URL. Browsers without
native dialog support cannot invoke this action. History UI, snapshots and branching
remain deferred; there is no attempt deletion.

### Pro compatibility prerequisite for SE-019 (historical)

Core remains independently installable and never reads or changes Pro Workspace
responses. At SE-019 implementation, the combined Core/Pro feature required a
separate Pro compatibility ticket that:

- Recognises/displays `restarted` historical attempts, keeps their owned Workbooks
  accessible and read-only, and never offers Continue or editing for them.
- Binds Workspace save requests to the attempt rendered in the browser; validates
  ownership, current status and expected identity inside Pro's locked persistence
  operation before any response mutation. Resolving latest at save time is unsafe.
  Pro's lock must serialize with Core's existing Sprint-row transaction protocol;
  a separate preflight read or unrelated lock leaves a race with restart.
- Preserves completed-attempt History/Workbook behaviour and all existing responses.
- Tests with updated Core: same-Step stale tabs, save/restart races, repeated restarts,
  all historical statuses, completed restarts, authorization and retained responses.

The Pro version available during SE-019 had incompatible status handling and
latest-at-save behaviour. The merged PRO-006.3 baseline now passes the focused
restart, History and structural-recovery acceptance recorded in
[SE-020 validation](validation/se-020.md), with its broader Workspace-suite and
environment limitations stated there. Core adds no Pro integration code or Pro
History redesign. [SE-019 validation](validation/se-019.md) retains the original
implementation evidence and prerequisite requirements.

## My Sprints member Dashboard (SE-013)

The built-in core/free Dashboard is at `/sprint-engine/dashboard/` and needs no
WordPress Page. Sprints → Settings → General shows its canonical link. Anonymous visitors
go to WordPress login and return here. The standalone page shares Runner branding.
Save & Exit returns to My Sprints without a write; Start and Completion offer
Back to My Sprints. The author's completion CTA stays separate.

Only published, password-free, launchable, structurally valid Sprints accepted by
Runner Availability and the current member's AccessManager appear. In Progress,
Available and Completed sections appear in that order when populated. Cards show
authored excerpts (no generated descriptions), optional featured images and duration.
Continue opens saved progress. Start opens the Runner overview without enrolling.
Completed cards can reopen completion or restart after explicit confirmation using
the existing authenticated REST nonce-protected endpoint. Prior attempts are kept.

Viewing My Sprints calls ProgressService::get_state() once per accessible Sprint;
it never resumes/repairs or changes progress. This intentionally favours canonical
state correctness over batch queries. Any unsafe state read gives a generic 503.
The latest attempt determines classification; historical attempts are never shown.
In Progress sorts by activity descending, Completed by completion descending,
Available by title A–Z; all ties use title then Sprint ID. Invalid/null UTC times
sort last. The Dashboard introduces no new stored personal data or settings.

The `sprint_engine/dashboard_items` filter receives a flat list of authorized
normalized items and the current user ID, after all eligibility and canonical state
checks. Each item contains sprint_id (int), title/excerpt (plain strings), runner_url
(canonical URL), featured_image (core attachment HTML or empty), duration (the
Meta::sprint_duration array, empty when absent), state (not_started/in_progress/completed),
completed_steps/total_steps (int), percentage (number), started_at/last_activity_at/
completed_at (nullable UTC datetime strings), attempt_id/attempt_number (nullable
ints, internal only). Trusted extensions must preserve this shape and member access;
the core groups/sorts filtered items. This is not a public member REST read API.

The `sprint_engine/dashboard_template` filter receives the default template path
and authorized context (state/status/sections, or generic error). Paths use the same
Runner safety checks: readable local PHP under plugin/mu-plugin/theme code, with
realpath containment and no wrappers/uploads/null bytes. No other Pro API is added.

The `sprint_engine/dashboard_header_actions` action (Core 0.2.1) fires once in the
built-in Dashboard header, immediately after the introductory paragraph and before
Sprint sections. It receives the already-authorized `$sprint_engine_context` array:
`state`, `status`, and `sections` for success, or `state`, `status`, and a generic
`message` on a read error. Login requests redirect before rendering; unrelated
pages do not fire it. Trusted callbacks may echo links/actions and must escape
their own output by context and authorize any destination independently. With no
listener, the Dashboard display and behaviour are unchanged. Template overrides
are responsible for their own hook placement. No history UI is included in Core.

Responses set DONOTCACHEPAGE, private/no-store/no-cache and noindex/nofollow headers
and robots metadata. Configure upstream caches to bypass the Dashboard route.
Upgrading a corrected pre-release 0.1.0 installation to 0.2.0 registers both member
routes and softly refreshes rewrite rules once after successful installation.
No Permalinks save or reactivation is required. Failed installation leaves rewrites
unchanged; ordinary requests do
not flush them. The 0.3.0 candidate retains schema 2 without a storage migration.
See [SE-013 validation](validation/se-013.md) for evidence and limitations.

### Dashboard presentation hooks (Core 0.3.0 candidate)

The built-in template provides these additive presentation hooks inside an
authenticated, successfully resolved `ready` Dashboard render:

- `do_action( 'sprint_engine/dashboard_before_sprint_sections', $context )`
  fires exactly once inside `<main id="se-dashboard-main">`, before the existing
  individual Sprint sections, including when all three Core sections are empty.
  Its sole argument is the existing authorized context (`state`, `status`,
  `sections`), unchanged. A trusted extension may output an accessible section
  with an `<h2>` and its own appropriately escaped content/links.
- `apply_filters( 'sprint_engine/dashboard_has_additional_sections', false, $context )`
  runs once after that action with the same authorized context. Default `false`
  preserves “No Sprints are available to you yet.” when Core sections are empty.
  Only exact boolean `true` suppresses this message; `1`, `'true'`, arrays, objects
  and all other values retain it. Populated Core sections render regardless of
  the result. Coordinate rendering and this signal using the same request-local
  authorized extension data. Core does not capture/parse callback HTML or infer
  additional content availability.
- `do_action( 'sprint_engine/dashboard_card_context', $item, $state )` fires once
  for each individual Sprint card actually rendered, immediately after its `<h3>`
  and before its excerpt/other descriptive content. `$item` is exactly the safe
  normalized item documented above, after `dashboard_items` and grouping/sorting;
  `$state` is its canonical display state (`in_progress`, `not_started`,
  `completed`). Invocation follows the existing section/card order. Excluded or
  inaccessible Sprints receive no call; private Step instructions are not supplied.
- `do_action( 'sprint_engine/dashboard_card_actions', $item, $state )` fires once
  for each rendered card with the same item and state as `dashboard_card_context`.
  It runs inside `.se-dashboard__actions`, in the wrapping row after the primary
  Start, Continue or Restart control. The completed Sprint link and restart status
  follow that row. Trusted callbacks may echo escaped secondary actions and
  must independently authorize their destinations.

No new hook runs for login/error contexts, even if a partial context contains
sections. Without listeners the default Dashboard presentation is unchanged.
Header/title/navigation, skip link, main landmark, card controls, sorting,
branding and private/no-store/noindex
handling remain intact. `dashboard_header_actions` retains its header placement
and established error-context behavior; `dashboard_completed_card_actions` still
runs after completed-card controls. Existing template overrides own placement of
all presentation actions; `dashboard_items` and template/context contracts are
unchanged. Existing extensions do not need to adopt the new hooks.

After plugins load, check for
`ThePath\SprintEngine\Dashboard\Dashboard::SUPPORTS_CARD_ACTIONS` before using
`dashboard_card_actions`. Core defines this constant as `true` in builds that
provide the hook in the built-in template. This distinguishes builds with the
same version metadata.

These hooks do not authorize access, grant entitlement, read History, create
attempts or change progress. Core's coordinator still owns Sprint authentication,
availability/access and canonical state projection, with no additional queries.
The extension owns additional data lookup, ownership/access checks, escaping,
destination authorization and scoped styling; the authenticated member is available
through `get_current_user_id()`. Trusted PHP callbacks are not sandboxed and must
preserve these read-only/privacy boundaries. Core contains no Journey model,
labels, relationships or deduplication policy. See the illustrative consumer and
verification in [SE-021 validation](validation/se-021.md).

## Sprint Runner

Publish a valid, launchable Sprint and visit `/sprint/{sprint-slug}/` using
WordPress pretty permalinks. Logged-out visitors go to WordPress login with this
URL as their return destination by default; the SE-017 presentation filter below
can opt into a generic access screen. Logged-in users see Ready to start, their one
canonical current Step, or Sprint complete. Viewing Ready to start creates no
progress. Returning in progress invokes the existing service's resume/recovery
operation. Start Sprint and Complete & Continue use authenticated POST requests;
successful writes reload this same canonical URL. JavaScript is required for writes.
See [se-005 validation](validation/se-005.md) for routes, responses, security and deployment checks.

The plugin owns the template and responsive stylesheet; it uses normal WordPress
content filters for Gutenberg and native audio. Member responses send private,
no-store cache headers. Configure any upstream cache to bypass `/sprint/*`.
Member REST responses, including authentication and validation errors, also send
private/no-store headers. Upstream caches must respect these headers or bypass
the Sprint Engine REST namespace; plugin code cannot configure the host/CDN.

Plugin CSS/JS URLs use `Assets::version()` (plugin version plus SHA-256 of file
bytes). Changed assets get new URLs even when deployment preserves timestamps;
unchanged files remain cacheable. This applies to Runner and Sprint admin assets,
including packaged installations. If a file cannot be read, the plugin version
is the safe fallback. Deploy PHP/templates/assets together, and verify asset
requests return CSS/JavaScript rather than a cached error page. After deployment,
compare the `ver` query parameter and computed button styles in a private browser.
The fallback cannot fingerprint an unreadable file; correct file permissions.

**Existing schema-1 development installations:** a successful plugin version upgrade
registers both Runner and Dashboard routes before a one-time soft rewrite flush.
Fresh activation also registers both before flushing. No manual Permalinks save or reactivation is
needed for the corrected pre-release 0.1.0 → 0.2.0 upgrade, and ordinary requests
do not flush rewrites.

Access integrations can supply an `AccessProvider` to `AccessManager` or use
`sprint_engine/user_can_access_sprint` with decision, user ID and Sprint ID.
`sprint_engine/runner_template` receives the default path and authorized context;
replacements must be readable PHP files under installed plugin/theme directories.
See [se-004 validation](validation/se-004.md) for the context/API contract and remaining checks.

### Authored block presentation (SE-029, Core 0.4.0 candidate)

The built-in Runner and administrator Step Preview share scoped H2–H6 defaults
inside Step and Welcome content. The default sizes descend at mobile and desktop
widths; Sprint and Step application titles retain their existing sizes. Gutenberg
font-size presets, custom/fluid typography, colours and explicit spacing take
precedence. An intentional authored size can therefore change the default order.

Native WordPress Accordion toggles inherit their heading typography and colours.
Uncustomised toggles use Runner brand variables for hover/active/expanded states;
expanded state has an inline-start border independently of focus. Keyboard focus
retains the two-tone Runner ring. Authored backgrounds remain visible, and native
icon order, rotation, ARIA state and Interactivity API behaviour stay with WordPress.
Details keeps its native summary/disclosure marker and needs no additional CSS.

Accordion requires WordPress 6.9+; Details requires 6.3+. Core's WordPress 6.0
minimum is unchanged, and Core does not polyfill blocks absent from WordPress.
The Core 0.4.0 candidate includes this change and the SE-028 hook below.

For the finite block compatibility matrix, use a fresh disposable loopback
WordPress install with Twenty Twenty-Five (or Twenty Twenty-Two), the current
plugin activated, `SE_TEST_WP_ROOT`, `SE_TEST_DISPOSABLE=yes`, and
`SE_TEST_HTTP_BASE` pointing to its running server. The fixture creates test
Sprints, Steps, a member, sessions and branding; never run it on a real site.

```sh
php tests/browser/blocks-fixture.php > blocks.json
node tests/browser/blocks.cjs blocks.json
php tests/browser/blocks-fixture.php verify blocks.json
```

Install Playwright and its Firefox/WebKit engines for all three engines; Chromium
defaults to installed Chrome (`SE_BROWSER_CHANNEL` can override it).
`SE_BROWSER_ENGINES=chromium,firefox,webkit` selects the matrix, and
`SE_BROWSER_OUTPUT` selects its ignored screenshot/computed-style report directory
(default `.tools/se029-browser`). Keep the private cookie/nonce fixture JSON out
of Git. See [SE-029 validation](validation/se-029-runner-heading-accordion-styles.md)
for exact environments, outcomes, limitations and owner staging checks.

### After-Step content action (SE-028, Core 0.4.0 candidate)

`do_action( 'sprint_engine/runner_after_step_content', $step_identity )` fires
exactly once per eligible built-in Runner render, immediately after the Step's
closing `</article>` and before `.se-runner__actions` and its Complete & Continue
or Complete Sprint control. Callback output is a separate sibling region after
all authored, normally rendered Step content. The action applies to every authored
Step, including the first and final, in both Content and Task modes.

Eligibility requires the authenticated, authorized member's `in_progress` Runner
with a real canonical current Step and attempt. Ready to start, completed, login,
denied/public gateway, unavailable/error and administrator Step Preview (saved or
autosaved content) never invoke it. Preview remains independent of member attempts.

Core constructs one new allowlisted array solely from its already-resolved Runner
context, containing exactly these positive integer values:

| Key | Core source |
| --- | --- |
| `sprint_id` | Resolved Sprint ID |
| `step_id` | Canonical current Step ID |
| `attempt_id` | Canonical current attempt ID |
| `attempt_number` | Canonical current attempt number |

Request/query/body IDs do not select these values. No full presentation context,
instructional HTML, user data or participant responses are passed. The authenticated
member is available through `get_current_user_id()`.

This is a read/presentation action, not a lifecycle event or an authorization
token. It fires again on each eligible render. Emission adds no database query,
progress transition, attempt creation, state repair or metadata write. Runner's
existing resume/recovery operation remains separate and unchanged. Extensions must
independently reauthorize member access, ownership, current Step/attempt, nonce
and transaction safety before reading or writing private extension data. Trusted
callbacks must escape their own HTML, preserve document structure/accessibility
and keep rendering read-only; action return values are ignored.

With no listener, Core emits no wrapper, placeholder or new focusable element;
existing Step markup, actions, navigation and private-cache handling are unchanged.
Template overrides own placement of this hook. Existing completion/follow-up hooks
retain their placement and payloads. Core provides no extension UI or storage.

Published Core 0.3.0 predates this action; version `0.3.0` alone does not establish
support. A separately approved patch release must version and publish the hook
before public consumers can rely on it. Consumers must decide their own
compatibility/capability handling after that release strategy is settled.
See [SE-028 validation](validation/se-028-runner-step-content-hook.md).

### Administrator Step preview (SE-023)

In Gutenberg, open **View → Preview Step** to render the Step in a new tab. In
narrow editors and WordPress versions without the View menu extension point, use
**Options → Preview Step**. A Step can be a draft and its Sprint can be unpublished.
The preview uses the built-in Runner, including its saved branding, Stage, Task
guidance, featured image and WordPress-rendered blocks. Step position appears
only when the saved Sprint structure provides it.

Preview Step uses WordPress autosave for edited titles and block content. WordPress
may save an author's edits directly to their draft or keep them in a per-author
autosave. Save the Step to include changes to the featured image, Sprint
association, Stage, mode or estimated minutes. The Preview Mode notice identifies
the content source.

The private site-root request requires the current administrator's session nonce
for that Step and the capability to edit it. The preview accepts an autosave only
when it belongs to the current administrator and Step. The response uses
private/no-store and noindex headers. Configure any cache that serves before
WordPress to bypass requests with the `sprint_engine_step_preview` parameter.

The preview shares the built-in Step presentation with the Runner. It has no
participant state or progress controls. Blocks that require an active participant
session, such as Pro Workspace, can show their normal unavailable state. See
[SE-023 validation](validation/se-023.md) for the native editor integration and
acceptance evidence.

### Presentation hooks (SE-017, Core 0.2.1)

These extension points run in the built-in templates and never change entitlement
or progress. No listeners produce no visible change. Trusted PHP callbacks must
escape their output and authorize any linked destination independently. Template
overrides own their placement of these actions.

- `do_action( 'sprint_engine/runner_completed_actions', $completed )` runs once
  per authenticated, authorized completed Runner render, after the creator's
  completion message/CTA and before Restart Sprint. `$completed` contains exactly
  integer `sprint_id`, `attempt_id`, `attempt_number`, derived from the resolved
  Sprint and the current member's canonical completed attempt. Rendering again
  fires again; this is a presentation action, not a lifecycle event.
- `do_action( 'sprint_engine/dashboard_completed_card_actions', $item )` runs
  after each completed card's existing actions, inside its content container.
  `$item` is the existing authorized normalized Dashboard item documented above,
  after the trusted `dashboard_items` filter and existing grouping/sorting.
  No extra member identifier or unrelated records are supplied. The authenticated
  member is available through `get_current_user_id()`; active, available and
  excluded Sprints never receive this action.
- `do_action( 'sprint_engine/runner_access_denied_actions', $sprint_id )` receives
  only the integer Sprint ID. Core resolves the route and checks publication,
  passwordlessness, Launchable status, linear structure and Step readiness before
  recognizing a denial. Authenticated denials still come from AccessManager.
  The template uses an explicit internal `access_denied_sprint_id` marker on its
  generic `error`/403 context, never error-message matching. Ordinary 404/503 and
  content-readiness failures have no marker or denial hook. No title, excerpt,
  Step, progress, response, Workbook or arbitrary metadata is supplied.
- `apply_filters( 'sprint_engine/runner_show_public_access_gate', false, $sprint_id )`
  runs only for anonymous visitors after the same Core readiness checks. Each
  invocation starts with false; only exact boolean `true` enables a generic 403
  access screen with a normal Login link returning to the canonical Runner URL
  and the denial action above. Missing callbacks and every other return value
  preserve the login redirect. Core does not check anonymous purchase entitlement.

Both denial flows retain generic copy, HTTP 403, private/no-store/no-cache,
DONOTCACHEPAGE and noindex/nofollow. Neither reaches ProgressService, content
rendering or mutation JavaScript. The public filter changes presentation only;
it cannot authorize Sprint/Step content or member REST access. Callback returns
from actions are ignored. Extensions are trusted installed PHP code: Core cannot
sandbox a callback that deliberately writes, changes headers or leaks data.
Callbacks must preserve these boundaries and advertise only content appropriate
to their independent policy. Core supplies no recommendations or commerce logic.
See [SE-017 validation and callback examples](validation/se-017.md).

### Post-completion follow-up hook (SE-018, Core 0.3.0 candidate)

`do_action( 'sprint_engine/runner_completed_followup_actions', $completed )` runs
once per authenticated, authorized completed Runner render, immediately after
the completion **Back to My Sprints** link and before the closing
`se-runner__completion` container. It receives one array with exactly integer
`sprint_id`, `attempt_id`, `attempt_number`, using the same canonical payload as
`runner_completed_actions`. Core constructs that payload once from its existing
server-authorized Runner context; request identifiers never select it.

The SE-017 `runner_completed_actions` still runs after the creator message/CTA
and before Restart Sprint. Both fire on each eligible render, including revisits;
neither is a lifecycle event. Anonymous, not-started, in-progress, denied,
missing or malformed route contexts do not fire either. Historical completed
attempts do not trigger them while the canonical attempt is in progress.

This additive presentation action adds no markup without listeners, no access or
progress writes, and no recommendation logic. Trusted callbacks must escape their
output and authorize linked destinations independently, and can access the member
through `get_current_user_id()`. Action return values are ignored. Template
overrides own their hook placement. Dashboard and access-denied hooks are unchanged.
See [SE-018 validation](validation/se-018.md). The hook first appeared in
development source during the 0.2.3 cycle and is included in the 0.3.0 candidate.
WordPress.org Core 0.2.2 predates SE-018. The
[SE-026 release review](validation/se-026-release-0.2.3.md) records the original
candidate and why it was held.

## Runner Branding

Administrators can open **Sprints → Settings → Branding** to choose an
optional Media Library logo, primary/background/surface/text/muted colours and
Square, Subtle, Soft or Rounded corners. Typography offers the website's
declared body font, Sprint Engine's system default, or a locally bundled font.
The live preview updates before saving. Branding is **site-wide for every Sprint**.
Primary-button text contrast is
automatic by default. Optional **Primary button text colour** accepts a six-digit
hex value; clear it to restore Automatic. A preview warning flags poor button or
text/background contrast without blocking saving. Arbitrary colours and authored block
colours still need an accessibility review.

New and existing installations without a saved font choice use **Use website
font**. Core uses the system stack when it cannot resolve a supported website
font. Select **System default** to keep the previous system typography.
Save applies on the next application request. **Reset to defaults** deletes only
`sprint_engine_runner_branding`; it never changes Sprint content or progress.
See [SE-008 validation](validation/se-008.md) for the original branding contract
and [SE-024 validation](validation/se-024.md) for typography resolution, privacy
and extension guidance.

## Compatibility decisions and limitations

- Focused compatibility testing of the approved Core candidate covered
  WordPress 7.2-RC4 on PHP 8.3.36 and MariaDB 10.11.11. The record covers fresh
  install, Gutenberg/media, registration and an in-place upgrade with existing
  progress. Final stable confirmation is pending.
  [SE-033 validation](validation/se-033-wordpress-7-2-compatibility.md)

- Release minimums are PHP 8.0+ and WordPress 6.0+. The candidate readme records
  Tested up to WordPress 7.2 based on [RC4 verification](validation/se-033-wordpress-7-2-compatibility.md).
  Final stable confirmation remains pending.
  PHP 8 string APIs are used at runtime. See [SE-011 validation](validation/se-011.md) for compatibility
  evidence and target-host checks; metadata alone is not runtime test evidence.
- Administrators author content using existing `manage_options` capabilities.
  Custom author roles/capabilities are deferred until explicitly specified.
- Activate per site. Network-wide activation is rejected with an actionable
  message. Automatic multisite provisioning is outside the 0.3.0 candidate scope.
- Runner requires pretty permalinks and a published, launchable, valid Sprint.
- Structure writes require transactional WordPress `posts` and `postmeta` tables
  (InnoDB on MySQL/MariaDB). Unsupported storage engines are rejected before writes;
  the plugin does not convert or change core table schemas. The official SQLite
  integration is used for local testing. Do not invoke structure operations inside
  an existing database transaction; they own their transaction boundary.
- Distribution licence: GPLv2 or later; canonical GPL version 2 text is in LICENSE.

## Developer installation and packaging

Copy the plugin source into `wp-content/plugins/sprint-engine`, then activate
**Sprint Engine**. Composer dependencies are development tools only; the plugin
does not need them at runtime.

To build and verify an uploadable archive, enable PHP's ZIP extension and run:

```sh
php tools/package.php
php tests/package.php
php tests/release.php
```

The archive is `dist/sprint-engine.zip`. It includes the directory `readme.txt`
and the separate `changelog.txt` for earlier releases. Compare extracted files
with the exact committed source. The [SE-034 handoff](validation/se-034-release-0.4.0.md)
covers the versioned ZIP and the separate WordPress.org listing images.
The ZIP container hash can change with timestamps or compression. Generated ZIPs,
dependencies and disposable test installations are ignored and must not be committed.

## Verification

SE-031.3 adds conditional native participant registration and optional narrow
native-form closure in development source. See [the current accounts contract](participant-accounts.md),
[operator security guide](participant-registration-security.md),
[archived issue](discovery/se-031-3-issue.md) and
[executed validation](validation/se-031-3-native-registration.md).
Registration classes separate request/browser validation, native insertion,
objective/confirmed policy, bounded atomic state and expiry. Runner resolution
remains read-only; registration processing occurs only at the existing actual
request preparation boundary. No Pro edits, version/schema/rewrite/dependency
changes, automatic Start or settings tabs are part of this implementation.

SE-032 implements **General, Participant Accounts and Branding** as native links
on the existing Settings page. Only the selected tab renders its controls and
assets. General contains Dashboard navigation and all Tutorial actions; Branding
keeps the full preview. Each independent save/error/reset returns to its tab.
Mode-specific enhancement retains native disclosures without JavaScript and
keeps inactive values. Setup warnings use Gutenberg’s native notice area in
Sprint/Step editors, with the same capability and policy checks. See
[navigation, compatibility and test contracts](validation/se-032-settings-organisation.md).
The [SE-031.4 Core validation](validation/se-031-4-final-technical-acceptance.md)
records the standalone matrix. The [merged candidate acceptance](validation/se-031-4-complete-technical-acceptance.md),
[SE-033 RC4 verification](validation/se-033-wordpress-7-2-compatibility.md) and
[SE-034 release record](validation/se-034-release-0.4.0.md) record the subsequent
technical evidence and the distinction between release preparation and publication.

The additional `composer test:registration` suites need a correctly configured
disposable HTTPS native-mysqli site and `proc_open` for independent database
workers. They include transaction preservation, callback transactions and deletion
of live replay state between health and mutex acquisition. The database suite
creates/drops one guarded disposable InnoDB probe table and requires visibility of
its own same-user connection in `information_schema.PROCESSLIST`; it never needs
production credentials. The separate `participant-registration-storage.php` test
requires disposable DB-administrator grants and `SE_TEST_DB_ADMIN=yes` to prove
actual restricted-grant denial. See [database follow-up evidence](validation/se-031-3-database-compatibility.md).
These tests are separate from the general regression
command, like tutorial lifecycle tests. The committed browser test and guarded
fixtures are documented in SE-031.3 validation. Neither tests nor fixture flags
belong in the runtime package or an ordinary site.

Run the focused password browser journey with
`node tests/browser/participant-registration-passwords.cjs` using the guarded
registration harness. The password matrix covers fresh native browser login
after logout and native web password recovery. The validation record documents
the optional WooCommerce and Pro modes and their fixtures.

`composer test:installer` separately runs the SE-031.4.1 native MySQL/MariaDB
schema/negative/concurrency tests against an activated, marked disposable site.
It requires the existing registration-harness guard and `proc_open`. The separate
`installer-permissions.php` suite also requires `SE_TEST_DB_ADMIN=yes` and a
disposable SQL administrator to create/remove test accounts. These destructive
fixture tests must not run on ordinary sites or SQLite. See
[installer validation and setup](validation/se-031-4-1-installer-compatibility.md).

```sh
composer install
composer check
find src -name '*.php' -exec php -l {} \;
php -l sprint-engine.php
php -l uninstall.php
```

The class filenames intentionally match the specification; PHPCS excludes only
WordPress's filename convention. Runtime code otherwise uses WordPress standards.

For integration checks, first install a **fresh disposable** WordPress site with
a non-default database prefix and administrator user ID 1. Copy this plugin into
its plugins directory, but leave it inactive. Then run:

```sh
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/foundation.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/tutorial.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/authoring.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/structure.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/progress.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/attempts.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/mid-sprint-restart.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/step-change-recovery.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/attempt-history.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/migration.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/runner.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/dashboard.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/runner-admin.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/rest.php
SE_TEST_WP_ROOT=/path/to/wordpress SE_TEST_DISPOSABLE=yes php tests/integration/prefixing.php
node --check assets/js/runner.js
node --test tests/js/*.test.cjs
```

**Never point this test at a real site.** It creates content/users, deliberately
drops the Step progress table, and simulates a database failure. Start with a
fresh database for each test run. It supports WordPress's normal MySQL/MariaDB
connection and the official SQLite integration for a local smoke test.

Checks cover clean activation, admin/editor registration, private native REST
reads, table writes/unique constraints, repeatable `dbDelta`, version upgrades,
database failure/recovery, downgrade refusal, and data retention. PHP warnings
and notices during plugin testing are promoted to exceptions.

`composer test` runs release metadata, the asset regression check and the WordPress suites
when these environment variables are set.
The authoring suite covers native REST creation of a five-Step chain, metadata
round trips, validation, metabox nonce/capability checks, warnings, and Gutenberg
registration/content preservation. The structure suite exercises the PHP service,
authenticated AJAX, exact membership checks, stale edits, transaction rollback,
parent changes, read-only controls and editor asset scoping. The progress suite
covers repositories, the complete linear lifecycle, idempotency, UTC, stale-state
recovery, rollback, hooks and duplicate requests from independent PHP processes.
It requires PHP CLI `proc_open` for the concurrency checks.

`composer test:tutorial` is separate because it requires an initially inactive
Core plugin with no previous Sprint installation evidence. Use a fresh disposable
database for that suite; do not run it after foundation against the same database.
It covers failed first activation, explicit choices, transaction rollback,
independent concurrent installers, tutorial content, access and reinstallation.

The Runner suite covers routing, access, state coordination, content rendering,
template validation, assets and lifecycle retention. Optionally set
`SE_TEST_HTTP_BASE` to a running loopback server serving the same disposable site
to check actual login redirects, status/cache headers and all three Runner states.

See [se-001 validation](validation/se-001.md), [se-002 validation](validation/se-002.md),
[se-002-1 validation](validation/se-002-1.md), [se-003 validation](validation/se-003.md) and
[se-004 validation](validation/se-004.md) for executed and
remaining checks.
