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
