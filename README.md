# Contractor Quote Block Lite

Let visitors see a ballpark price for a roofing or painting job, worked out from your own prices. A block and a shortcode.

A free WordPress plugin by [Kelvarion Works](https://kelvarionworks.com/plugins/). GPLv2 or later.

> Read the code before you use it on a site that matters, as you would with any plugin.

## Install

1. Download `kelvarion-contractor-quote-block-lite-v1.0.4.zip` from this repository's **Releases** page.
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, choose that ZIP and click **Install Now**, then **Activate**.

Use the release ZIP, not GitHub's "Download ZIP" button: that archive has the wrong folder name and WordPress would install it as a different plugin.

**To update:** download the newer release ZIP and upload it the same way. WordPress asks whether to replace the installed version: choose **Replace current with uploaded**. Your settings are kept. This plugin does not update itself, so watch this repository's Releases page, or <https://kelvarionworks.com/plugins/>.

Needs WordPress 6.0 or newer and PHP 7.4 or newer. The plugin makes no external requests and collects nothing.

Visitors pick a service, enter a size and see a price range straight away.

* Starter templates for roofing and painting.
* Your own services, units, prices, starting and largest quantities and minimum job fee, up to 12 services per trade.
* "Instant Quote Calculator" block and `[kelvarion_quote]` shortcode.
* Dot or comma decimal separator and any currency symbol.
* Your phone number as a tap-to-call link under the estimate.
* No external requests, no tracking, no jQuery. It collects nothing from visitors.

**The starter prices are samples, not market rates.** Visitors see nothing until you tick "Show to visitors" for a trade and save.

### How a price is calculated

Quantity × price per unit, raised to your minimum job fee if lower, then shown as a range of 10% either side. The low end never goes below the minimum fee. Amounts are rounded to whole currency units. Taxes are not added.

### Pro plugin

A separate paid plugin from Kelvarion Works adds a quote request form that emails you, urgency pricing, four more trades, a quantity slider, a chosen accent color and an adjustable range. This free plugin is complete on its own and does not expire.

## Set up

1. Go to Settings → Quote Calculator Lite, enter your prices, tick "Show to visitors" for your trade and save.
2. Add the "Instant Quote Calculator" block to a page, or paste `[kelvarion_quote trade="roofing"]`.

Shortcode attributes: `trade` (`roofing` or `painting`) and `title`.

## Frequently Asked Questions

### I added the calculator but visitors see nothing.

Tick "Show to visitors" for that trade under Settings → Quote Calculator Lite and save. If you use a page cache, clear it afterwards. Until then, only signed-in users who can edit posts see a preview.

### Is the price a binding quote?

No. It is shown as a ballpark range with a disclaimer you can edit. Check the rules in your area about advertised estimates.

### What happens if I move to the Pro plugin?

Keep Lite installed while you activate Pro. On first activation Pro copies your prices, services and which trades are shown, and your existing blocks and shortcodes keep working. Its quote request form starts switched off; turn it on in the Pro settings when you want it. Then deactivate and delete Lite.

### Is any data sent to Kelvarion Works or anyone else?

No. The plugin makes no external requests.

### What happens when I delete the plugin?

Its settings are removed.

## Changelog

### 1.0.4
* Fixed: a service name, unit, disclaimer or currency text that ends in something like "R&R" or "T&G" is now kept as you typed it.
* Fixed: an emptied minimum job fee now means no minimum. A fee that is not a number keeps the earlier fee, and the settings screen says so.
* Fixed: stored settings that another program has damaged no longer break the page or the settings screen, and never show visitors the sample prices.
* Fixed: text in square brackets also stays plain text when a theme processes shortcodes a second time.
* Changed: a trade name the plugin does not know shows visitors nothing, and a note to people who can edit the page. Before, it showed the roofing calculator.
* The readme now links to the page about the paid plugin.

### 1.0.3
* The settings screen now loads its styles from an enqueued stylesheet instead of printing them in the page.

### 1.0.2
* Fixed: titles, notes, prices or links that contain square brackets (for example "[gallery]") can no longer trigger a shortcode on the page.
* Translation-ready: every text is wrapped for translation, the block editor text is now picked up by translation tools, and a translation template (languages/kelvarion-contractor-quote-block-lite.pot) is included.

### 1.0.1
* Up to 12 services per trade (was 6), the same as the paid plugin. There are no per-page or per-trade usage limits.

### 1.0.0
* First release.

## How light is it?

* On a page with a calculator it loads **5.7 KB of CSS and JavaScript (2.2 KB gzipped)** in 2 requests. On every other page it loads nothing. No jQuery.
* For comparison, on a page with one calculator: Calculated Fields Form 5.6.1.0 (default form) loaded 762.1 KB raw (210.0 KB gzipped) in 18 requests, and Cost Calculator Builder 4.0.21 (a sample calculator) loaded 2,225 KB raw (546.9 KB gzipped) in 47 requests. Cost Calculator Builder also loaded jQuery (104.4 KB raw, 36.0 KB gzipped) on pages with no calculator.
* No admin notices, banners or upgrade nags: the plugin registers no `admin_notices` hook, and a test checks it.

Those two plugins are form and calculator builders that do far more than this one (many field types, PDFs, payments), and Calculated Fields Form is also sold one-time. This plugin only does trade price ranges. Measured on one test site, so treat the numbers as a comparison, not a guarantee for your host.

## More

* Other Kelvarion plugins and tools: <https://kelvarionworks.com/plugins/>
* Questions and bug reports: open an issue here, or write to kelvariondev@gmail.com.

## License

GPLv2 or later. See [LICENSE](LICENSE). This repository holds only the free plugin's code.
