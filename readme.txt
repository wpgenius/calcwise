=== Kalcy – Financial Calculators ===
Contributors: wpgenius, mkrndmane
Tags: calculator, sip calculator, emi calculator, financial calculator, investment calculator
Requires at least: 6.6
Tested up to: 7.1
Requires PHP: 7.4
Stable tag: 1.1.7
License: GPLv3 or later
License URI: https://www.gnu.org/licenses/gpl-3.0.html

SIP, lump sum, SWP, goal and EMI calculators with live results and charts. Add them with a block or a shortcode.

== Description ==

Kalcy adds financial calculators to your site. Visitors move a slider or type a value, and the results, amounts in words and chart update at once.

= Calculators =

* **SIP**: what a monthly investment grows to.
* **Lump sum**: what a one-time investment grows to.
* **SWP**: what is left after fixed monthly withdrawals, and when the money runs out.
* **Goal**: the monthly investment needed to reach a goal, after inflation.
* **EMI**: the monthly instalment of a loan, with a yearly repayment schedule.

= Add a calculator =

* **Block**: add the "Kalcy Calculator" block, or one of its variations (SIP calculator, EMI calculator, …), and pick the calculator. Its sidebar sets each field's starting value and limits for that block.
* **Shortcode**: `[kalcy type="sip"]`. Types: `sip`, `lumpsum`, `swp`, `goal`, `emi`.

Set a field's starting value or limits in the shortcode with the field name, plus `_min`, `_max` or `_step` for its limits:

`[kalcy type="emi" principal="2500000" years="15" years_max="25"]`

Several calculators can be placed on one page.

= Settings =

Settings → Kalcy:

* Currency symbol and its position, digit grouping (Indian: 12,34,567 or international: 1,234,567) and amounts in words.
* Main and second colour.
* The disclaimer under every calculator.
* Starting values and limits of each calculator for the whole site. A block or shortcode can still change them.

= Built for every visitor =

* Works with a keyboard and screen readers: every value has one labelled input, results are announced when they change, and each chart comes with a table of its values.
* Default colours meet WCAG AA contrast. Animations are turned off for visitors who prefer reduced motion.
* Translation-ready, including amounts in words.
* Loads only on pages that show a calculator, with no jQuery.

= Privacy =

Kalcy doesn't collect, store or send any visitor data. Calculations run in the visitor's browser, it sets no cookies and it loads nothing from other sites.

== Installation ==

1. In Plugins → Add New, search for "Kalcy", or upload the zip.
2. Activate the plugin.
3. Add the "Kalcy Calculator" block to a page, or paste a shortcode such as `[kalcy type="sip"]`.
4. Optionally, set the currency, colours and limits in Settings → Kalcy.

== Frequently Asked Questions ==

= Is the result financial advice? =

No. The calculators give estimates based on the values entered. They are not financial advice. You can change the disclaimer shown under every calculator in the settings.

= Can I use another currency? =

Yes. Set the currency symbol, its position and the digit grouping in Settings → Kalcy.

= Can I change the starting values and limits? =

Yes: for the whole site in Settings → Kalcy, and per calculator in the block sidebar or the shortcode.

= How do I translate the calculators? =

All text, including amounts in words and the short units on the chart (K, L, Cr, M), is translatable on translate.wordpress.org or with a plugin such as Loco Translate.

= Which libraries does Kalcy include? =

All bundled code is GPL-compatible, loaded from your own site (no CDN), with its readable source in the plugin:

* [financial-calculators](https://github.com/wpgenius/financial-calculators-js) 1.2.0 (MIT): formulas, number formatting and amounts in words. Source in `src/vendor/financial-calculators/`.
* [Chart.js](https://www.chartjs.org/) 4.6 (MIT): the charts.

Their licence notices are in `THIRD-PARTY-NOTICES.txt`.

The plugin's own source, including the block, is on [GitHub](https://github.com/wpgenius/kalcy-financial-calculators).

= Is my data deleted when I delete the plugin? =

Only if "Delete data on uninstall" is ticked in the settings. On a multisite network, each site's own setting decides for that site.

== Screenshots ==

1. The SIP calculator: sliders, results in figures and words, and the growth chart.
2. The EMI calculator with the principal and interest split and a yearly repayment schedule.
3. The SWP calculator: balance and withdrawals year by year.
4. The Kalcy Calculator block and its sidebar in the editor.
5. Settings: currency, number format, colours, disclaimer and each calculator's limits.

== Changelog ==

= 1.1.7 - 2026-12-06 =

* Maintenance: Rename the plugin to Kalcy – Financial Calculators

= 1.1.6 - 2026-12-04 =

* Maintenance: Rename the plugin to Kalcy – Financial Calculators

= 1.1.5 - 2026-12-04 =

* Update contributors in readme.txt

= 1.1.4 - 2026-11-29 =

* Maintenance release.

= 1.1.3 - 2026-11-26 =

* Security: Every PHP file the plugin ships blocks direct access
* Maintenance: Removed unused template and email code
* Maintenance: Bundled financial-calculators library ships with its licence file

= 1.1.2 - 2026-11-26 =

* Maintenance: financial-calculators library updated to 1.2.0

= 1.1.1 - 2026-11-26 =

* Fix: One calculator that fails to start no longer stops the others
* Fix: Block editor: old charts are destroyed when the preview refreshes
* Fix: Unique IDs when calculators come from separate requests
* Fix: Errors while showing results show a message instead of breaking the calculator

= 1.1.0 - 2026-11-26 =

* Security: Calculator output escaped where it is printed
* Enhancement: SIP calculator
* Enhancement: Lump-sum calculator
* Enhancement: SWP (systematic withdrawal) calculator
* Enhancement: Goal calculator: the monthly investment a goal needs, after inflation
* Enhancement: EMI calculator with a yearly repayment schedule
* Enhancement: Shortcode: [kalcy type="…"] with per-field values and limits
* Enhancement: Kalcy Calculator block, with a variation for each calculator
* Enhancement: Several calculators can share one page
* Enhancement: Settings: currency, digit grouping, colours, disclaimer and limits
* Enhancement: Accessibility: keyboard, screen readers and WCAG AA colours
* Enhancement: Translations, including amounts in words
* Enhancement: Optional data removal on uninstall, multisite-aware
* Enhancement: Formulas, number formatting and amounts in words from the financial-calculators library
* Enhancement: Charts and calculations bundled and served from your site, without jQuery
* Fix: Plugin description matches what the plugin does
* Maintenance: financial-calculators library updated to 1.1.1
* Maintenance: Readme, screenshots and Playground demo
* Maintenance: Plugin Check clean and guideline review

= 1.0.0 - 2026-11-25 =

* Initial release.
