# Catalog Checkup for WooCommerce

[![Latest release](https://img.shields.io/github/v/release/kiajahan/catalog-checkup)](https://github.com/kiajahan/catalog-checkup/releases/latest)
[![Tests](https://github.com/kiajahan/catalog-checkup/actions/workflows/tests.yml/badge.svg?branch=main)](https://github.com/kiajahan/catalog-checkup/actions/workflows/tests.yml)
[![License GPL-2.0-or-later](https://img.shields.io/badge/license-GPL--2.0--or--later-blue)](LICENSE)

Find WooCommerce products customers cannot buy. Catalog Checkup flags missing prices, broken buy links and invalid discounts, then groups the results by urgency.

[Install](#install) · [Read the report](#read-the-report) · [All checks](#what-it-checks) · [Add a custom check](#add-your-own-check)

![A catalog scan finds two products with a problem. The report links directly to a ceramic bowl set with no price.](.github/media/demo.gif)

The checks run locally on your WooCommerce data. They leave product details unchanged and send no catalog data to external services. No account is required. All features are free.

## Install

Requires WordPress 6.5+, WooCommerce 8.0+ and PHP 7.4+.

1. [Open the latest release](https://github.com/kiajahan/catalog-checkup/releases/latest) and download `catalog-checkup-<version>.zip` under **Assets**.
2. In WordPress, go to **Plugins → Add New → Upload Plugin**, select the ZIP, install it and activate the plugin.
3. Open **WooCommerce → Catalog Checkup** and click **Check all products**.

Available in English, Persian (فارسی) and Turkish (Türkçe), with right-to-left support.

## Read the report

| | What it means for the shop | When to fix it |
|---|---|---|
| **Problems** | Customers cannot buy the product, or see something wrong. Every day it stays like this can cost sales. | Today |
| **Warnings** | The product can be bought, but something is missing or does not add up. A free price (0) or wrong stock can cost money too, so take those two first. | This week |
| **Tips** | Nothing is wrong. The product could be found or understood more easily. | When you have time, or never: you can hide a tip that does not matter for your shop |

Choose **Edit product**, fix it and save. Catalog Checkup checks the product again when you save it. For example, WooCommerce hides the purchase button on a product with no price: enter the price, save, and the product leaves the list.

Use **Download for Excel** to share an `.xlsx` file with one row per finding and links back to the products. [Download a sample report](docs/sample-report.xlsx) with invented products to see what it looks like.

<details>
<summary>View the full sample report, a shop with nothing to fix, and the Persian screen</summary>

![The report: how the shop is doing, what was found by urgency, then the products to fix](docs/screenshots/report.png)

**Nothing to fix.** This is what a healthy catalog looks like:

![The report says "Everything looks good": no problems, warnings or tips](docs/screenshots/healthy.png)

**In Persian**, right to left and with Persian digits:

![The same report in Persian with right-to-left layout](docs/screenshots/report-fa.png)

</details>

## What it checks

**Problems** (customers cannot buy it, or it is shown wrongly)

- No price, or a variable product where no variation has a price
- A sale price that is not lower than the regular price
- An external or affiliate product whose buy button has no link, or a link that cannot work, such as `#`

**Warnings** (it looks unfinished, or something does not add up)

- The price is 0, or some variations have no price
- A sale that ended, but the product is still sold at the sale price
- No name, or a name of only spaces or HTML tags
- No image, or an image that was deleted from the Media Library
- No category, no description, or an empty grouped product
- Text an AI chatbot wrote to you instead of to customers, such as "Sure! Here is a product description:" (English and Persian)
- Stock: no quantity, negative, "In stock" with nothing left, or "Out of stock" with items left

**Tips**

- A very short description, an image without alternative text, no SKU, the same name as another product, a buy button that goes to a search page, or an external product with no price

After the first scan, checks run when you save a product. Visitors never trigger a scan.

Prefer to look by hand first? Read [5 WooCommerce product mistakes that quietly cost you sales](docs/5-woocommerce-product-mistakes.md).

## Troubleshooting

**The check stopped before the end.** It runs from your browser in batches of 20, so it stops when you close the page, lose the connection or are signed out. Nothing is lost: products checked so far stay in the report. Sign in, open the page and click **Check all products again**. It starts from the beginning.

**"The check could not continue."** The server did not answer one batch properly. Refresh the page and try again. If it stops at about the same place each time, look at **WooCommerce → Status → Logs** or your host's error log for that moment. Most often another plugin fails on one product, or the server's time limit is very short.

**"This product could not be checked."** Only that product failed, and the check went on without it. The message names the error, which often comes from another plugin that changes products.

**The Excel download is missing.** The button appears when there is at least one problem, warning or visible tip, and it is hidden while a check is running.

**The Excel download fails or the file is damaged.** A very large report may need more memory than the server allows. See [how much memory it takes](#speed-in-big-shops) and ask your host to raise the PHP memory limit. The file needs a program that reads `.xlsx`, such as Excel, LibreOffice or Google Sheets.

**A fixed product is still listed.** If an import or another program changed it, WordPress may not have noticed. Click **Check again** in its row.

## Speed in big shops

Measured with version 1.7.0 and invented products, through the same requests the browser sends:

| Products | Full check | Open the report | Excel export | Memory for the report | Memory for the export |
|---|---|---|---|---|---|
| 1,000 | 6 seconds | 0.2 s | 0.3 s | 22 MB | 26 MB |
| 10,000 | 1 minute | 0.7 s | 2.5 s | 46 MB | 120 MB |
| 50,000 | 5.4 minutes | 4.5 s | 14 s | 160 MB | 474 MB |

This was a laptop (Intel Core Ultra 7 155H, PHP 8.5, WordPress 7.2, WooCommerce 11.3) with an SQLite test database and few other plugins. A real shop uses MySQL and shared hosting is often several times slower, so take this as a comparison between sizes, not a promise. In the test, 1 product in 20 had no price, 1 in 10 no description, 1 in 4 no SKU, and none had a picture. An export with fewer findings needs less memory. With about 50,000 products and many findings, the PHP memory limit should be above 512 MB.

## Add your own check

```php
// Warn about products without a weight.
add_filter( 'catalogcheckup_product_issues', function ( $issues, $product ) {
	if ( $product->is_type( 'simple' ) && ! $product->is_virtual() && ! $product->has_weight() ) {
		$issues[] = array( 'my_no_weight', 'warn', array() ); // error, warn or info
	}
	return $issues;
}, 10, 2 );

add_filter( 'catalogcheckup_issue_message', function ( $text, $issue ) {
	return 'my_no_weight' === $issue[0] ? 'No weight, so shipping cannot be calculated.' : $text;
}, 10, 2 );
```

`catalogcheckup_product_facts` changes what the built-in checks see, for example to read a price kept by another plugin.

## For developers

```
includes/class-catalogcheckup-rules.php   the checks, plain PHP without WordPress
includes/class-catalogcheckup-check.php   reads products and stores results
includes/class-catalogcheckup-admin.php   the report screen
includes/class-catalogcheckup-xlsx.php    writes the Excel file
tests/                         tests for the checks, and for a real shop
tools/                         translation files, changelog, zip and a check for broken links
```

```
php tests/test-rules.php
php tests/test-xlsx.php
php tests/integration/run.php /path/to/wordpress/wp-load.php   # local test site only
python tools/build_translations.py                              # after changing a text
python tools/build-zip.py
```

## Contributing

Bug reports, translations, tests and code are welcome, in English or Persian. Start with [CONTRIBUTING.md](CONTRIBUTING.md). Everyone taking part follows the [Code of Conduct](CODE_OF_CONDUCT.md). Please report security problems privately, as described in [SECURITY.md](SECURITY.md).

A translation into [Arabic](https://github.com/kiajahan/catalog-checkup/issues/9) is open for anyone who would like to help. Contributors are thanked by name here and in the release notes.

Thanks to [berkhanozturk](https://github.com/berkhanozturk) for the Turkish translation.

What changed in each version: [CHANGELOG.md](CHANGELOG.md).

## Related projects

- [Rival Price Watch](https://github.com/kiajahan/rival-price-watch): tracks competitor prices for WooCommerce products.
- [Product Price Reader](https://github.com/kiajahan/product-price-reader): a PHP library that reads the price, currency and stock status from a product page.

## License

GPL-2.0-or-later. See [LICENSE](LICENSE).
