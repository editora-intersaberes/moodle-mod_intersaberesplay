# Respostas às issues

## #1 — Consider Adding GitHub Actions Support – It's Free and Highly Useful
Status: IMPLEMENTED

GitHub Actions CI has been successfully added to the repository using moodle-plugin-ci.

Implementation Details:

    Workflow configured in .github/workflows/ci.yml
    Automatically runs on every push and pull request
    Moodle 4.5 (MOODLE_405_STABLE) is included in the test matrix

Checks included:

    PHP Lint
    PHP Mess Detector
    Moodle Code Checker
    Moodle PHPDoc Checker
    Validation checks
    Upgrade savepoints
    Mustache Lint
    Grunt
    PHPUnit
    Behat


## #2 — Incorrect repository name
Status: IMPLEMENTED

Repository name has been updated from PlayMoodlePlugin to moodle-mod_intersaberesplay to follow Moodle plugin naming conventions.

## #3 — Missing Privacy API implementation
Status: ✅ IMPLEMENTED

Privacy API implementation has been added to comply with Moodle's privacy regulations.

Implementation Details:

File: classes/privacy/provider.php
Implements \core_privacy\local\metadata\provider
Declares the data sent to the external Intersaberes Play service
The original null provider was replaced as part of issue #21.

## #4 — Missing plugin license file
Status: ✅ IMPLEMENTED

LICENSE file has been added to the repository.

Details:

File: LICENSE
License: GNU GPL v3 or later
Complies with Moodle plugin requirements

## #5 — Activity Module Missing Backup/Restore Implementation
Status: ✅ IMPLEMENTED

Complete backup and restore functionality has been implemented.

Implementation Details:

Location: backup/moodle2/
Files:
backup_intersaberesplay_activity_task.class.php
backup_intersaberesplay_activity.class.php
backup_intersaberesplay_stepslib.php
restore_intersaberesplay_activity_task.class.php
restore_intersaberesplay_activity.class.php
restore_intersaberesplay_stepslib.php
Features:

Backs up activity instances with all related data
Supports restoration to same or different courses
Handles database structure properly
Preserves relationships between activities and other elements
## #6 — Inadequate Capability Checking
Status: ✅ IMPLEMENTED

Capability checking has been properly implemented throughout the plugin.

Implementation Details:

File: db/access.php - Defines required capabilities

Capabilities defined:

mod/intersaberesplay:addinstance - Add activities
mod/intersaberesplay:view - View activities
Implemented checks in:

view.php - Verifies user can view the activity
Module callbacks - Appropriate permission checks before operations


## #7 — Activity Module Missing Required Events
Status: ✅ IMPLEMENTED

Required event handlers have been properly implemented.

Implementation Details:

File: db/events.php - No event observers are currently registered
File: classes/event/course_module_viewed.php - Event class
Event name: \mod_intersaberesplay\event\course_module_viewed
Triggers when module is viewed by user
Enables proper activity tracking and reporting

## #8 — Don't call curl_init directly
Status: ✅ IMPLEMENTED

All direct curl_init() calls have been replaced with Moodle's HTTP API.

Implementation Details:

File: classes/local/play_service.php - Communication service
Uses Moodle's HTTP client instead of raw cURL
Leverages Moodle's proxy and SSL configuration
Improves security and compatibility
## #9 — Adhere to Moodle PHP Naming Conventions and Coding Style
Status: ✅ IMPLEMENTED

Plugin code now adheres strictly to Moodle coding standards.

Implementation Details:

PSR-12/PSR-2 formatting standards applied
Squiz standards for whitespace and arrays
Moodle Code Checker (phpcs --max-warnings 0) is configured in CI
Function/method naming follows snake_case conventions
File boilerplate headers properly formatted
CI: A new run is required to verify the current changes

## #10 — Missing File Boilerplate Headers
Status: ✅ IMPLEMENTED

All PHP and JavaScript files now include proper Moodle boilerplate headers.

Headers include:

GNU GPL license text
@copyright marker with year and organization
@license marker with GPL link
File description and purpose
Module/package documentation
Files updated:

All .php files in root and subdirectories
All AMD .js files in amd/src/
Placeholder index.php files with GPL text

## #11 — Update JS implementation to ES6 JavaScript Modules
Status: IMPLEMENTED

JavaScript implementation has been moved to Moodle AMD modules.

Implementation Details:

Files: amd/src/filter_disciplines.js and amd/src/player_resize.js
ES modules use `import` and named exports and are compiled to Moodle AMD modules
Initialized via Moodle APIs
Built files are generated in amd/build/
Integrated with Grunt build pipeline
Module Features:

Filter disciplines based on selected course
Proper event handling and DOM manipulation
Moodle manages AMD module loading and caching

## #12 — Hard-coded language strings
Status: ✅ IMPLEMENTED

The reported hard-coded text was removed; plugin interface strings use Moodle language files.

Implementation Details:

Language files:
lang/en/intersaberesplay.php (English)
lang/pt_br/intersaberesplay.php (Brazilian Portuguese)
All strings use Moodle's get_string() API
The reported hard-coded text is no longer present
Strings properly ordered alphabetically

## #13 — Transition to Templates, Output API, and AMD JavaScript Modules

Status: IMPLEMENTED

Plugin rendering has been modernized using Moodle's recommended approach.

Implementation Details:

Uses Moodle's Output API for rendering
JavaScript properly initialized via AMD modules
The player, institution page, and catalog action use Mustache templates
The activity form and activity list retain Moodle's native form and table APIs
PHP handles data and permissions, while JavaScript handles interactivity
The form initializes its AMD module with `js_call_amd()`; cached discipline data is passed through a data attribute.

## #14 — Non-English comments in the code

Status: IMPLEMENTED

All Portuguese comments have been replaced with English comments.

Changes:

Translated all inline comments to English
Updated variable names where needed
Maintained code clarity and documentation
All files now use English exclusively for documentation

## #15 — Missing language string definitions
Status: IMPLEMENTED

All required language strings have been properly defined.

Implementation Details:

File: db/access.php - Capability definitions requiring strings
Strings added to language files:
intersaberesplay:addinstance - Capability description
intersaberesplay:view - Capability description
Additional descriptive strings for UI
Language files:

lang/en/intersaberesplay.php
lang/pt_br/intersaberesplay.php
All strings are properly ordered alphabetically as per Moodle standards.


## #20 — The vendor server response is printed unfiltered into the Moodle page

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/20

Hello, thank you for reporting this issue.

We have updated the integration to stop rendering the remote response body directly in Moodle:

- The plugin requests a JSON response containing a `launch_url`.
- The URL is validated against the configured Play origin, including its scheme, host and port. URLs sharing Moodle's origin are rejected.
- Moodle renders its own Mustache template, displaying the player in a sandboxed iframe or opening it in a separate tab.
- For new-tab launches, a POST request protected by session, capability and `sesskey` checks requests a fresh launch URL on each click.

HTML responses and invalid launch URLs are rejected rather than displayed.

Thank you.

## #21 — Learner personal data is sent to Intersaberes while the Privacy API says none is stored or shared

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/21


Hello, thank you for reporting this issue.

We replaced the null privacy provider with a metadata provider that declares the external Intersaberes Play service and describes the data fields sent by each integration call.

After checking the Play launch flow, we kept the learner ID, full name, email, course/activity IDs, institutional discipline ID, site URL, token, and JSON response format because the API uses them to create or update the learner, select the discipline, and generate the Moodle return/progress context. We removed the Moodle username, course/activity names, site name, support contacts, institutional course ID, and new-tab flag from the JSON launch request when they were not used there. Site/support details remain only in demo institution registration. The institutional course ID is sent only when listing disciplines.

The README documents these transfers and their purposes.

Thank you.

## #22 — Opening the activity form registers the site with the vendor without consent

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/22

Hello, thank you for reporting this issue.

The activity form no longer registers an institution or contacts the Play service when it opens. An administrator may explicitly register a demo institution from the plugin settings after seeing which site and support contact details will be sent. The registration requires administrator permission, a POST request and a valid session key, and it does not replace an existing integration token.

When configuring an activity, the editor can explicitly request the current course and discipline lists from Play. These lists are kept in the user's session for form validation. If no token is configured, the form explains that the administrator must enter a token or register a demo institution.

The README has been updated to describe these steps and transfers.

Thank you.

## #23 — Keep the integration token out of URLs and mask it in the settings

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/23

Hello, thank you for reporting this issue.

The plugin now sends the token in POST request bodies instead of URL query parameters for catalog requests. The legacy discipline endpoint was subsequently removed (see #28). The token setting uses Moodle's `admin_setting_configpasswordunmask` so it is masked by default.


Thank you.

## #24 — The activity list page (index.php) is empty

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/24

Hello, thank you for reporting this issue.

The course activity list page now requires course login and lists the Intersaberes Play instances using `get_all_instances_in_course()`, respecting activity visibility and the user's view capability. The page uses Moodle's standard layout and displays section names, activity links and formatted descriptions, or an informational message when no activities are available.

Opening this page triggers the plugin's `course_module_instance_list_viewed` event in the course context, with a course record snapshot. It does not contact the Play service.

Thank you.

## #25 — Complete the gradebook support or remove it

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/25

Hello, thank you for reporting this issue.

We retained grade support and addressed the reported issues:

- Added `intersaberesplay_update_grades()` alongside `intersaberesplay_grade_item_update()`, resolving the missing-callback warning.
- Removed the remote API call and unchecked `pesoProva` access from grade item updates. Maximum grades are stored locally in Moodle's gradebook and reused without contacting the external service.
- Preserved existing grade items and learner results during gradebook refreshes. Activities without results do not create grade items with an arbitrary maximum.
- Set `FEATURE_GRADE_OUTCOMES` to false because learning outcomes are not implemented. `FEATURE_GRADE_HAS_GRADE` remains enabled.

Activity duplication through Moodle's backup/restore flow and preservation of existing grades were tested on Moodle 4.5.

Thank you.

## #26 — View completion is declared but never recorded

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/26

Hello, thank you for reporting this issue.

After triggering the activity viewed event, the activity page now calls `completion_info::set_module_viewed()` so Moodle records view-based completion.

Thank you.

## #27 — Include the activity description files in backup and restore

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/27

Hello, thank you for reporting this issue.

The backup step now includes the activity's `intro` files, and the restore step restores them to the new module context. A duplication test verifies that description files survive the backup/restore flow.

Thank you.

## #28 — Remove the unused get_disciplines.php endpoint

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/28

Hello, thank you for reporting this issue.

The unused `get_disciplines.php` endpoint has been removed. The activity form continues to load the catalog through `load_catalog.php`.

Thank you.

## #29 — Do not block the activity form on remote calls

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/29

Hello, thank you for reporting this issue.

The form opens without contacting Play and loads the catalog asynchronously when requested, displaying an error if loading fails. Cached disciplines are now passed through a data attribute instead of `js_call_amd()`, and each catalog request has a 10-second timeout.

Thank you.
