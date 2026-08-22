=== YT Sub Counter ===
Contributors: myndsyn, ronknight
Tags: youtube, subscriber count, widget, counter, channel
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 3.2.1
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html

Display your YouTube channel's subscriber count with a shortcode or widget.

== Description ==

YT Sub Counter displays a YouTube "Subscribe" button with your channel's live subscriber count, powered by the official YouTube subscribe button embed.

You can add the button with the `[ytsub]` shortcode, which works in any theme including block themes, or with the included "Youtube Subscribers" widget if your theme has widget areas.

Site-wide defaults are configured under Settings > YT Sub Counter:

* Channel ID
* Layout (default or full)
* Theme (default or dark)
* Subscriber count visibility (shown or hidden)

Any of these can be overridden per shortcode, for example `[ytsub theme="dark" count="hidden"]`, or per widget.

== Installation ==

1. Upload the plugin files to the `/wp-content/plugins/show-youtube-subscribers-count` directory, or install the plugin through the WordPress plugins screen directly.
2. Activate the plugin through the 'Plugins' screen in WordPress.
3. Go to Settings > YT Sub Counter and enter your YouTube Channel ID. You can find your Channel ID at https://www.youtube.com/account_advanced
4. Add the `[ytsub]` shortcode to any post or page, or add the "Youtube Subscribers" widget if your theme has widget areas.

== Frequently Asked Questions ==

= Nothing is displayed =

Check that a Channel ID is set under Settings > YT Sub Counter, or directly on the shortcode or widget. The button is not rendered when no channel is configured.

= The button shows an error =

Make sure you've entered a valid YouTube Channel ID, not a custom URL or a handle beginning with @. Your Channel ID is the string starting with "UC" shown at https://www.youtube.com/account_advanced

= I can't find Appearance > Widgets =

Block themes, including the recent default WordPress themes, do not have widget areas, so the Widgets screen does not exist for them. Use the `[ytsub]` shortcode instead, which works in every theme. You can add it to a page with the Shortcode block, or place it anywhere in the Site Editor.

= Can I show more than one channel? =

Yes. Set the channel on the shortcode itself, for example `[ytsub channel="UCxxxxxxxxxxxxxxxxxxxxxx"]`. Any shortcode attribute overrides the site-wide setting.

= What shortcode attributes are available? =

`channel`, `layout` (default or full), `theme` (default or dark) and `count` (default or hidden). Anything you omit falls back to the setting saved under Settings > YT Sub Counter.

== External services ==

This plugin relies on Google's YouTube subscribe button embed to render the live subscriber count and "Subscribe" button. This is a third-party/external service provided by Google.

On front-end pages that display a subscribe button, the plugin enqueues Google's `platform.js` script from `https://apis.google.com/js/platform.js`. Pages with no shortcode or widget on them do not load it. Once loaded, that script (running in the visitor's browser, not on your server) connects to YouTube/Google servers to render the subscribe button and fetch the channel's live subscriber count. As with any embedded third-party script, this transmits the visitor's IP address and standard browser/request data (such as the user agent and referring page) to Google, and may set Google cookies, in accordance with Google's own policies.

No data is sent to Google from your server, and the plugin itself does not collect, store or transmit any personal data.

This service is provided by Google LLC:
* Terms of Service: https://policies.google.com/terms
* Privacy Policy: https://policies.google.com/privacy
* YouTube Terms of Service: https://www.youtube.com/t/terms

The script is required for the subscribe button to work, so there is no setting to disable it. Removing the shortcode and widget, or deactivating the plugin, stops it from loading.

== Screenshots ==

1. The subscribe button with the live subscriber count on the front end.
2. The Youtube Subscribers widget, for themes with widget areas.

== Changelog ==

= 3.2.1 =
* New: settings screen under Settings > YT Sub Counter for site-wide defaults.
* New: [ytsub] shortcode, so the button can be used on block themes that have no widget areas.
* New: Settings link on the plugins screen.
* Improve: widget options left empty now fall back to the site-wide settings.
* Fix: option values (default, full, dark, hidden) were passed through translation functions, which could break the button on non-English sites.
* Harden: channel IDs and select values are validated against an allow list on save and on output.
* Privacy: Google's platform.js is now loaded only on pages that actually display a subscribe button, instead of on every front-end page.
* Remove: an empty stylesheet and a placeholder script that were enqueued on every front-end page.
* Docs: describe when platform.js is loaded, and correct the screenshot list.
* Update: tested up to WordPress 7.1.

= 3.1.1 =
* Fix: "Tested up to" now correctly lists only the major WordPress version.
* Docs: disclose the external YouTube/Google platform.js service in this readme.
* I18n: text domain corrected to match the plugin slug (show-youtube-subscribers-count).
* Security: escape the filtered widget title with esc_html() before output.
* Fix: renamed the generic "google" script handle to the prefixed "ytsub-youtube-platform".

= 3.1.0 =
* Security: escape widget output (channel, layout, theme, count) with esc_attr() to prevent stored XSS via widget settings.
* Fix: enqueue js/main.js as a script instead of a stylesheet.
* Fix: correct asset URL resolution so css/js load from the plugin root.
* Update: tested up to WordPress 7.0.2.

= 2.0.0 =
* Add theme options dark and default.
* Correct error when using a non custom YouTube URL.

= 1.0.0 =
* Initial release.

== Upgrade Notice ==

= 3.2.1 =
Adds a settings screen and a [ytsub] shortcode so the subscribe button works on block themes, which have no widget areas. Existing widgets keep working.

= 3.1.0 =
Fixes a stored XSS vulnerability in the widget's front-end output. Upgrade is strongly recommended.
