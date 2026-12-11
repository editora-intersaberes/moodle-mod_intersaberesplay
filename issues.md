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
