=== Accemieru ===
Contributors: katzollc
Tags: accessibility, wcag, japan, jis, accessibility statement
Requires at least: 6.8
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPL-2.0-or-later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Checks your site against JIS X 8341-3, the Japanese accessibility standard, and publishes your policy and test results.

== Description ==

In Japan, websites are expected to follow JIS X 8341-3:2016, the Japanese standard that matches WCAG 2.0. Many organizations publish a web accessibility policy (the target level and scope) and the test results for each success criterion.

Accemieru checks the pages of your site with axe-core, shows the results for each of the 38 success criteria of JIS X 8341-3 (levels A and AA), keeps a record of the criteria you checked by hand, and makes the policy and test results page. This plugin connects your WordPress site to Accemieru.

= What it does =

* Opens a free check of your front page on accemieru.jp (no account needed)
* Adds the ownership meta tag for Accemieru to your front page
* Shows the accessibility policy and test results with the shortcode [accemieru]. With a paid plan the statement is updated after each weekly check of the whole site
* Creates a draft accessibility page with the shortcode
* Optionally shows a "made with Accemieru" line under the statement. It is off until you turn it on in the settings

This plugin does not add a toolbar or change your pages for visitors. Automatic checks find only part of the problems; the other criteria need to be checked by people, and Accemieru lets you record those results.

= Account and pricing =

The free check needs no account. A free account checks 20 pages of one site every month and gives you a public statement page on accemieru.jp. Paid plans check 200 or more pages every week, including the smartphone width, send an email when new problems appear, and provide the automatic statement used by the shortcode. See https://accemieru.jp/ for prices. The Accemieru website is in Japanese.

== External services ==

This plugin connects to Accemieru (https://accemieru.jp/), a service operated by katzo LLC that checks web accessibility and makes the accessibility statement.

* What is sent: the site key you entered and whether the "made with Accemieru" line is turned on. The visitor's IP address and cookies are not sent. As with any request WordPress makes, the address of your site is included in the user agent
* When it is sent: when a page with the [accemieru] shortcode is shown and the statement is not in the cache (at most once an hour), and when an administrator opens the settings page
* Nothing is sent until you enter a site key
* The buttons on the settings page open accemieru.jp in a new tab with the address of your site filled in

Terms of service: https://mitsukebako.jp/terms/
Privacy policy: https://mitsukebako.jp/privacy/

== Installation ==

1. Activate the plugin and open "Settings > Accemieru"
2. Press "Check on accemieru.jp" to see the results of your front page
3. To check the whole site regularly, sign up for Accemieru, add your site, paste the ownership meta tag into the settings and verify the site on Accemieru
4. With a paid plan, enter the site key and put [accemieru] on your accessibility page, or press "Create a draft page"

== Frequently Asked Questions ==

= Does the plugin make my site compliant? =

No tool can do that alone. The plugin and Accemieru find problems that can be detected automatically, help you record the criteria checked by people, and publish the current status honestly.

= Does the plugin load scripts from another site for visitors? =

No. The statement is fetched by WordPress on your server and cached for an hour. Visitors' browsers do not connect to Accemieru.

= Why is the statement in Japanese? =

The statement is for visitors in Japan and refers to the Japanese standard, so it is written in Japanese whatever the admin language is. The settings page can be translated.

= What is shown if Accemieru cannot be reached? =

The last statement received in the past week. If there is none, nothing is shown to visitors, and administrators see the reason.

= Can I use it with the free account? =

You can use the free check and the ownership tag. The shortcode needs a paid plan. With the free account, link to your public statement page on accemieru.jp or copy the statement from the site page.

== Screenshots ==

1. The settings page
2. An accessibility page made with the shortcode

== Changelog ==

= 1.0.1 =
* The statement received from Accemieru is sanitized before it is cached.

= 1.0.0 =
* First release.
