# YoutubeSubscriberCount Plugin/Widget for Wordpress
Contributors: myndsyn, Ronknight
Tags: youtube, counter, subscriber
Requires at least: 5.0
Tested up to: 7.0
Requires PHP: 7.4
Stable tag: 3.1.1

# YoutubeSubscriberCount Plugin/Widget for Wordpress

A customizable widget that allows admins to add a Youtube Button to their Wordpress site. Enables admin to indicate Channel, Layout and Count visibility.

## Getting Started

Download the plugin and extract it inside the wp-content/plugins folder of your Wordpress site.

### Prerequisites

Indicate a valid Channel ID on Widget options.


Invalid Channel ID will cause the plugin to display Error. Get ID from here(https://www.youtube.com/account_advanced)


### Installing

Here's the step by step instructions on how to install the plugin.


First, download a copy of the plugin from Wordpress plugin directory, Bitbucket or our official website (https://pinoyitsolution.com/portfolio/wordpress-youtube-subscriber-count-plugin/).

Second, extract files on wp-content/plugins folder.

Third, go to your Wordpress Admin Plugins Page, find and activate "YT Sub Counter"

Fourth, go to Wordpress Admin Widgets Page, Look for Youtube Subscribers add to a widget area as desired.

Fifth, edit widget and change widget settings and save.

## Changelog ##

Project maintained on github at [ronknight/show-youtube-subscribers-count](https://github.com/ronknight/show-youtube-subscribers-count).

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