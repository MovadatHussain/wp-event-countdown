# event-countdown

Display days remaining until a local calendar date.

## Install and try

Copy this repository into `wp-content/plugins/wp-event-countdown` on a WordPress test site (PHP 7.4+). Activate it in Plugins.

Use [event_days date="2027-01-15"]. Dates use the site timezone and change at local midnight.

## Check

From the WordPress installation root, run:

```sh
wp plugin activate wp-event-countdown
wp eval-file wp-content/plugins/wp-event-countdown/checks/smoke.php
```

The smoke check exercises the plugin in a loaded WordPress environment. Deactivate from Plugins to disable the feature.
