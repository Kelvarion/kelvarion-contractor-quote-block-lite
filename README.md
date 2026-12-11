# Contractor Quote Block Lite

Let visitors see a ballpark price for a roofing or painting job, worked out from your own prices. A block and a shortcode.

A free WordPress plugin by [Kelvarion Works](https://kelvarionworks.com/plugins/). GPLv2 or later.

> **Built with AI assistance.** This plugin was written with the help of an AI model (Claude, by
> Anthropic) and then tested on real WordPress sites by its maker. Read the code before you use it on a
> site that matters, as you would with any plugin.

## Install

1. Download `kelvarion-contractor-quote-block-lite-v1.0.0.zip` from this repository's **Releases** page.
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, choose that ZIP and click **Install Now**, then **Activate**.

Use the release ZIP, not GitHub's "Download ZIP" button: that archive has the wrong folder name and WordPress would install it as a different plugin.

Needs WordPress 6.0 or newer and PHP 7.4 or newer. The plugin makes no external requests and collects nothing.

Visitors pick a service, enter a size and see a price range straight away.

* Starter templates for roofing and painting.
* Your own services, units, prices, starting and largest quantities and minimum job fee, up to 6 services per trade.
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

### 1.0.0
* First release.

## More

* Other Kelvarion plugins and tools: <https://kelvarionworks.com/plugins/>
* Questions and bug reports: open an issue here, or write to kelvariondev@gmail.com.

## License

GPLv2 or later. See [LICENSE](LICENSE). This repository holds only the free plugin's code.
