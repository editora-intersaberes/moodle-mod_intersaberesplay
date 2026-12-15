# Respostas às issues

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
