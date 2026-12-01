=== Sprint Engine ===
Contributors: thepath
Tags: lms, membership, onboarding, coaching, training
Requires at least: 6.0
Tested up to: 7.2
Stable tag: 0.4.0
Requires PHP: 8.0
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Turn courses, content and expertise into guided, action-focused journeys in WordPress. Works alongside your LMS or on its own.

== Description ==

**You have the content. Sprint Engine creates the journey.**

Sprint Engine turns content, expertise and repeatable processes into **guided, step-by-step experiences** in WordPress.

Each **Sprint** guides participants through focused Steps at their own pace.

= Make more of the LMS and membership you already have =

**Your LMS delivers the learning. Sprint Engine guides the doing.**

Bring courses, articles, videos and member resources together and guide people through applying what they learn.

* Help new members find their feet and reach their first win.
* Create a clear route through a growing content library.
* Connect courses and resources to practical activities.
* Guide participants from learning to implementation.

Your LMS manages course access. Sprint Engine provides the guided path.

= A lightweight LMS alternative for action-focused learning =

Build guided training and onboarding directly in WordPress. Combine learning content with tasks, reflection and real-world activities to move participants towards their goal.

= Turn your expertise into a guided programme =

Consultants, coaches, membership creators and WordPress agencies can turn a proven process into a repeatable experience that clients and members complete at their own pace.

= What could you create? =

* **Member onboarding:** Lead new members to their first meaningful result.
* **LMS learning pathways:** Turn scattered courses and resources into a clear journey.
* **Coaching and consulting:** Give clients a practical framework to follow.
* **Training and development:** Connect learning to everyday action.
* **Customer success:** Guide customers from getting started to seeing value.
* **Implementation and workflows:** Make repeatable processes easier to follow.

= Everything you need to create the journey =

* **Get started with confidence.** Follow the built-in Tutorial Sprint and learn how to build your first Sprint by actually creating one.
* **Build with ease.** Create Sprints and Steps using the familiar WordPress editor.
* **Welcome new participants.** Enable registration directly from eligible Sprints, or connect to your existing account system.
* **Guide every step.** Keep participants focused on the next action in a dedicated Sprint experience.
* **Keep momentum going.** Save progress and pick up where you left off.
* **Give everyone a home base.** Bring available, active and completed Sprints together in My Sprints.
* **Run it again.** Restart Sprints and preserve previous attempts.
* **Apply your brand.** Make the participant experience feel part of your website.
* **Make the finish count.** Celebrate completion and guide people towards their next action.

= Coming soon: Sprint Engine Pro =

Take the journey further with a premium extension in development:

* **Turn action into tangible work.** Let participants record answers, ideas, decisions and practical outputs as they go.
* **Create personal Workbooks.** Bring that work together to review, print and export.
* **See progress over time.** Revisit earlier Sprint attempts and saved Workbooks.
* **Connect Sprints into Journeys.** Build longer programmes from multiple Sprints.
* **Monetise your programmes.** Offer paid Sprint access through WooCommerce, with compatible subscription options.

These are planned Pro capabilities. This WordPress.org download is the free Sprint Engine Core.

= Build your first Sprint today =

New to Sprint Engine? Start with the built-in Tutorial Sprint.

Experience Sprint Engine from a participant's perspective whilst creating, publishing and running your own Sprint. Or jump straight in using the WordPress editor.

== Installation ==

1. Install and activate Sprint Engine from the WordPress Plugin Directory. Use a permalink structure other than Plain.
2. Choose the optional Tutorial Sprint from the Welcome screen, or create your own Sprint under **Sprints**. You can install the Tutorial later from **Sprints → Settings → General**.
3. Write an introduction and add Steps using Sprint Structure.
4. Add your content and activities, then save the Step order.
5. Publish each Step, mark the Sprint **Launchable**, and publish it.
6. Open the Runner URL to experience your Sprint. Configure **Sprints → Settings → Participant Accounts** before inviting participants.

== Frequently Asked Questions ==

= What is a Sprint? =

A Sprint is a sequence of Steps guiding someone towards an outcome, such as onboarding, developing a skill or implementing a process.

= Is there a tutorial to help me get started? =

Yes! The optional Tutorial Sprint guides administrators through creating, publishing and experiencing their first Sprint. Keep it as a reference.

= Can participants register directly from a Sprint? =

Yes. Use built-in WordPress account registration on eligible Sprints, connect your existing registration system or choose invitation-only access in **Sprints → Settings → Participant Accounts**.

Built-in registration requires HTTPS, a supported single-site WordPress setup, native registration enabled, a Subscriber default role and administrator confirmation of the setup requirements.

= Can I use Sprint Engine with my existing LMS? =

Yes. Link to courses, lessons and resources within your Steps. Your LMS handles course access and completion records; participants mark their Sprint Steps complete in Sprint Engine.

= Can Sprint Engine work as an LMS alternative? =

Yes, for guided training, onboarding and action-based programmes. Use a dedicated LMS alongside it for specialised functions such as graded quizzes or certificates.

= Can I use the WordPress block editor? =

Yes. Use native blocks, text, media and links for introductions and Steps.

= Can participants leave and resume later? =

Yes. Progress is saved for logged-in users, who can resume from the My Sprints dashboard at `/sprint-engine/dashboard/`.

= Can participants restart a Sprint? =

Yes. Restarting an active or completed Sprint creates a fresh attempt and keeps previous attempt records.

= Can I customise the experience? =

Yes. Apply your logo, colours and typography in **Sprints → Settings → Branding**. Choose the website font, system default or five locally hosted fonts. Customise completion messages and next actions.

= Who can create Sprints? =

Sprint authoring in Core is intended for WordPress administrators.

= Why won't my Sprint launch? =

Publish the Sprint and all its Steps, save a valid Step order and enable Launchable. Save WordPress Permalink settings to rebuild routes if necessary.

= What happens to my data if I deactivate or uninstall? =

Sprint Engine retains Sprint content, settings and progress records on deactivation and uninstall. Back up your database before manually deleting stored data.

== Screenshots ==

1. **Create a guided programme.** Turn content or a proven process into a focused Sprint.
2. **Shape the journey.** Arrange Steps into a clear path towards an outcome.
3. **Make every Step meaningful.** Combine instructions, resources and activities.
4. **Keep participants moving.** Deliver a focused, step-by-step experience in the Sprint Runner.
5. **Make progress visible.** Give participants one place to start, continue and revisit Sprints.
6. **Welcome new participants.** Enable branded registration directly from eligible Sprints.
7. **Learn by doing.** Follow the built-in Tutorial Sprint to create your first Sprint.

== Privacy and Data ==

Sprint and Step content is stored as WordPress content and metadata. Progress records are associated with WordPress user IDs and include attempt and Step identifiers, status and activity timestamps.

Built-in registration creates standard WordPress Subscriber accounts using names, email addresses, generated usernames and WordPress password hashing. WordPress handles sign-in and password recovery. Registration uses a temporary secure cookie and bounded, expiring security records containing keyed hashes, counters and expiry times to protect submissions and limit abuse. It does not add email ownership verification or marketing consent. Site owners should review native registration, author archive visibility and their account/security policies.

Core runs within WordPress. Bundled fonts are served locally, and embedded external content may make its own requests. Content, settings and progress are retained on deactivation and uninstall. Site owners should address these records, account data and retention in their privacy policies.

== Changelog ==

= 0.4.0 =

* New: Optional interactive Tutorial Sprint for administrators.
* New: Branded participant registration directly from eligible Sprints.
* New: Participant Accounts settings for built-in registration, existing account systems and invitation-only access.
* Improved: General, Participant Accounts and Branding settings tabs.
* Improved: Native Gutenberg heading and Accordion presentation in the Runner.
* Improved: Database installation compatibility.
* Added: Step content integration hook for extensions.
* Tested with WordPress 7.2 Release Candidate 4.
* Existing content, settings and progress are retained. No database schema migration required.


See changelog.txt for previous releases.

== Upgrade Notice ==

= 0.4.0 =

Adds an optional Tutorial Sprint and participant registration settings. Existing content and progress are preserved. Review Participant Accounts settings before enabling registration. Integrations upgrading from before 0.3.0 must supply the expected attempt ID for Complete Step and Restart.
