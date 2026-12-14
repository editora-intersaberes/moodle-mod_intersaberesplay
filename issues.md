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

After checking the Play launch flow, we kept the learner ID, full name, email, course/activity IDs, institutional discipline ID, site URL, token, and JSON response format because the API uses them to create or update the learner, select the discipline, and generate the Moodle return/progress context. We removed the Moodle username, course/activity names, site name, support contacts, institutional course ID, and new-tab flag from the JSON launch request when they were not used there. Site/support details remain only in demo institution registration. The institutional course ID is sent only when listing disciplines and querying the maximum test weight.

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

The plugin now sends the token in POST request bodies instead of URL query parameters for both catalog requests and the legacy discipline endpoint. The token setting uses Moodle's `admin_setting_configpasswordunmask` so it is masked by default.


Thank you.

## #24 — The activity list page (index.php) is empty

Issue: https://github.com/editora-intersaberes/moodle-mod_intersaberesplay/issues/24

Hello, thank you for reporting this issue.

The course activity list page now requires course login and lists the Intersaberes Play instances using `get_all_instances_in_course()`, respecting activity visibility and the user's view capability. The page uses Moodle's standard layout and displays section names, activity links and formatted descriptions, or an informational message when no activities are available.

Opening this page triggers the plugin's `course_module_instance_list_viewed` event in the course context, with a course record snapshot. It does not contact the Play service.

Thank you.
