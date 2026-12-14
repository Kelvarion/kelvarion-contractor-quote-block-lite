=== Kelvarion Contractor Quote Block Lite ===
Contributors: kelvarion
Tags: quote calculator, estimate, roofing, painting, contractor
Requires at least: 6.0
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.0.1
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Let visitors see a ballpark price for a roofing or painting job, worked out from your own prices. A block and a shortcode.

== Description ==

Visitors pick a service, enter a size and see a price range straight away.

* Starter templates for roofing and painting.
* Your own services, units, prices, starting and largest quantities and minimum job fee, up to 12 services per trade.
* "Instant Quote Calculator" block and `[kelvarion_quote]` shortcode.
* Dot or comma decimal separator and any currency symbol.
* Your phone number as a tap-to-call link under the estimate.
* No external requests, no tracking, no jQuery. It collects nothing from visitors.

**The starter prices are samples, not market rates.** Visitors see nothing until you tick "Show to visitors" for a trade and save.

= How a price is calculated =

Quantity × price per unit, raised to your minimum job fee if lower, then shown as a range of 10% either side. The low end never goes below the minimum fee. Amounts are rounded to whole currency units. Taxes are not added.

= Pro plugin =

A separate paid plugin from Kelvarion Works adds a quote request form that emails you, urgency pricing, four more trades, a quantity slider, a chosen accent color and an adjustable range. This free plugin is complete on its own and does not expire.

== Installation ==

1. In WordPress, go to Plugins → Add New → Upload Plugin and choose the ZIP file.
2. Activate the plugin.
3. Go to Settings → Quote Calculator Lite, enter your prices, tick "Show to visitors" for your trade and save.
4. Add the "Instant Quote Calculator" block to a page, or paste `[kelvarion_quote trade="roofing"]`.

Shortcode attributes: `trade` (`roofing` or `painting`) and `title`.

== Frequently Asked Questions ==

= I added the calculator but visitors see nothing. =

Tick "Show to visitors" for that trade under Settings → Quote Calculator Lite and save. If you use a page cache, clear it afterwards. Until then, only signed-in users who can edit posts see a preview.

= Is the price a binding quote? =

No. It is shown as a ballpark range with a disclaimer you can edit. Check the rules in your area about advertised estimates.

= What happens if I move to the Pro plugin? =

Keep Lite installed while you activate Pro. On first activation Pro copies your prices, services and which trades are shown, and your existing blocks and shortcodes keep working. Its quote request form starts switched off; turn it on in the Pro settings when you want it. Then deactivate and delete Lite.

= Is any data sent to Kelvarion Works or anyone else? =

No. The plugin makes no external requests.

= What happens when I delete the plugin? =

Its settings are removed.

== Screenshots ==

1. The roofing calculator on a phone.
2. Prices and the "Show to visitors" switch under Settings.

== Changelog ==

= 1.0.1 =
* Up to 12 services per trade (was 6), the same as the paid plugin. There are no per-page or per-trade usage limits.

= 1.0.0 =
* First release.
