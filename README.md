# YoutubeSubscriberCount Plugin/Widget for Wordpress
Contributors: myndsyn, Ronknight
Tags: youtube, counter, subscriber
Requires at least: 5.0
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 3.2.1

# YoutubeSubscriberCount Plugin/Widget for Wordpress

A customizable Youtube subscribe button for your Wordpress site, showing your channel's live subscriber count. Add it with the `[ytsub]` shortcode or the included widget, and configure Channel, Layout, Theme and Count visibility.

## Getting Started

Download the plugin and extract it inside the wp-content/plugins folder of your Wordpress site.

### Prerequisites

A valid YouTube Channel ID, which you can get from https://www.youtube.com/account_advanced. It starts with `UC`, and is not the same as your handle or custom URL. An invalid Channel ID makes the button render an error, and no Channel ID at all makes the plugin output nothing.

### Installing

1. Download a copy of the plugin from the WordPress plugin directory, from GitHub, or from our official website (https://pinoyitsolution.com/portfolio/wordpress-youtube-subscriber-count-plugin/).

2. Extract it into your `wp-content/plugins` folder, or upload the zip through Plugins > Add New > Upload Plugin.

3. Go to the WordPress admin Plugins page, find "YT Sub Counter" and activate it.

4. Go to **Settings > YT Sub Counter** and enter your Channel ID, along with the layout, theme and count defaults you want.

5. Add the `[ytsub]` shortcode to any post or page. On themes that have widget areas, you can instead add the "Youtube Subscribers" widget under Appearance > Widgets.

## Usage

Set your Channel ID under **Settings > YT Sub Counter**, then add the button with the shortcode:

```
[ytsub]
```

Any setting can be overridden per shortcode:

```
[ytsub channel="UCxxxxxxxxxxxxxxxxxxxxxx" layout="full" theme="dark" count="hidden"]
```

| Attribute | Values | Default |
| --- | --- | --- |
| `channel` | YouTube Channel ID | from settings |
| `layout` | `default`, `full` | `default` |
| `theme` | `default`, `dark` | `default` |
| `count` | `default`, `hidden` | `default` |

The "Youtube Subscribers" widget is still available for themes with widget areas. Block themes have no widget areas, so use the shortcode there.

## Changelog ##

Project maintained on github at [ronknight/show-youtube-subscribers-count](https://github.com/ronknight/show-youtube-subscribers-count).

### 3.2.1 ###

* New: settings screen under Settings > YT Sub Counter for site-wide defaults

* New: [ytsub] shortcode, so the button works on block themes that have no widget areas

* New: Settings link on the plugins screen

* Improve: widget options left empty fall back to the site-wide settings

* Fix: option values were passed through translation functions, which could break the button on non-English sites

* Harden: channel IDs and select values validated against an allow list on save and on output

* Privacy: Google's platform.js is loaded only on pages that display a subscribe button, instead of on every front-end page

* Remove: an empty stylesheet and a placeholder script that were enqueued on every front-end page

### 3.1.1 ###

* Fix: "Tested up to" now lists only the major WordPress version (7.0)

* Docs: disclose the external YouTube/Google platform.js service in readme.txt

* I18n: text domain corrected to match the plugin slug (show-youtube-subscribers-count)

* Security: escape the filtered widget title with esc_html() before output

* Fix: renamed the generic "google" script handle to the prefixed "ytsub-youtube-platform"

### 3.1.0 ###

* Security: escape widget output (channel, layout, theme, count) with esc_attr() to prevent stored XSS via widget settings

* Fix: enqueue js/main.js as a script instead of a stylesheet

* Fix: correct asset URL resolution so css/js load from the plugin root

* Update: tested up to WordPress 7.0.2

### 2.0.0 ###

* Add theme options dark and defaults

* correct error when using a non custom youtube URL


## Authors

* **Ronknight**

## License
License: GPLv2 or later
License URI: http://www.gnu.org/licenses/gpl-2.0.html