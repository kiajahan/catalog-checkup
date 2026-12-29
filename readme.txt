=== Catalog Checkup for WooCommerce ===
Contributors: lazykia
Tags: woocommerce, products, catalog, audit, inventory
Requires at least: 6.5
Tested up to: 7.2
Requires PHP: 7.4
Stable tag: 1.7.3
License: GPLv2 or later
License URI: https://www.gnu.org/licenses/gpl-2.0.html

Find missing prices, broken buy buttons, invalid discounts and stock errors in your WooCommerce shop. Get a prioritized report and export it to Excel.

== Description ==

Small shops add products in a hurry, import them from spreadsheets, or inherit them from an old site. Some end up with no price, so WooCommerce hides the "Add to cart" button. Some have an "external" buy button that links nowhere, or a sale price higher than the regular price. Nobody notices until a customer complains, or doesn't.

Catalog Checkup goes through every published product and lists what to fix, worst first.

**It reads only your own WooCommerce data.** It does not visit any website (not even your own pages), sends nothing anywhere and changes nothing. You fix each product yourself; the list updates when you save it.

Problems (the product cannot be sold or is shown wrongly):

* No price, so there is no "Add to cart" button.
* A variable product where no variation has a price.
* A sale price that is not lower than the regular price.
* An external/affiliate product whose buy button has no link, or a link that cannot work (for example `#`).

Warnings (the product sells worse or looks unfinished):

* Price is 0.
* Some variations have no price, so customers cannot pick them.
* A sale that ended but the product is still sold at the sale price (usually WP-Cron not running).
* An empty grouped product.
* No name, or a name of only spaces or HTML tags.
* No product image, or an image that was deleted from the Media Library.
* No category, or only "Uncategorized".
* No description at all.
* Text an AI chatbot wrote to you instead of to customers, such as "Sure! Here is a product description:" (English and Persian).
* Stock managed but no quantity, negative stock, "In stock" with nothing in stock, or "Out of stock" with stock on hand.

Tips:

* Very short description.
* Product image without alternative text (screen readers and image search).
* No SKU.
* Another product with exactly the same name (the SKUs are shown, so you can tell them apart).
* A buy button that goes to a search page instead of the product.
* An external/affiliate product with no price.

The report shows how many products have each issue; click one to see just those products. Each row links to the product's edit screen. You can also download the report as an Excel file.

**Persian (fa_IR) and Turkish (tr_TR) translations included**, with right-to-left screens for Persian.

Developers can add their own checks with the `catalogcheckup_product_facts`, `catalogcheckup_product_issues` and `catalogcheckup_issue_message` filters.

Catalog Checkup is free and open source (GPLv2 or later).

== Installation ==

1. Install and activate WooCommerce.
2. Upload the `catalog-checkup` folder to `/wp-content/plugins/`, or install the plugin from the Plugins screen.
3. Activate the plugin.
4. Go to **WooCommerce → Catalog Checkup** and click **Check all products**.

== Frequently Asked Questions ==

= Does it change my products? =

No. It only reads them and shows a list. You decide what to fix.

= Does it slow down my shop? =

No. Nothing runs for visitors. The check runs only when you click the button, in small batches from your browser. After the first full check, a product you save is checked again automatically.

= How long does a check take? =

About a second for every 20 to 50 products, depending on your server. You can stop it at any time; the products checked so far stay in the report.

= Does it send data anywhere? =

No. It makes no outside requests at all.

= A product is listed but I don't want to change it =

Tips are only suggestions and do not count as problems. If a kind of tip does not matter for your shop, for example because you leave out prices on purpose, open it and click "Hide this tip". Hidden tips are listed at the bottom of the report, where you can show them again. Problems and warnings cannot be hidden.

= Does it work in a shop with more than one language? =

Yes. It was tested with Polylang 3.9.3 (free): the products of every language are checked, and a translation with the same name is not reported as a duplicate. Other multilingual plugins have not been tested.

= What is removed when I delete the plugin? =

The stored results (one hidden field per product), the time of the last check and the list of hidden tips. Your products are not touched.

== Screenshots ==

1. The report: problems, warnings and tips first, then the products that need attention.
2. A shop where nothing urgent is left.

== Changelog ==

= 1.7.3 =
* New: Turkish translation in the GitHub edition, by berkhanozturk. Thank you!

= 1.7.2 =
* Fixed: in shops that use Polylang, the full check and the report left out the products of other languages. Products of every language are checked now, and a translation with the same name is not reported as a duplicate.

= 1.7.1 =
* Fixed: in the Excel report, a check added by other code could show the text of another product. This started in 1.7.0. The report on the screen and the built-in checks were not affected.

= 1.7.0 =
* New warning: a published product without a name. A name of only spaces or HTML tags counts as empty too. The report and the Excel file show the product ID (#123) for these products.
* Much faster in big shops: the search for products with the same name runs once per batch instead of once per product.
* The report and the Excel file need much less memory in big shops.

= 1.6.0 =
* New: "Download for Excel". The report as an Excel file (.xlsx) with one row per thing found, problems first, and links to edit and view each product. You can filter it, print it or send it to someone. Hidden tips are left out.

= 1.5.1 =
* Fixed: the message about a sale price that is not lower than the regular price gave the wrong reason. WooCommerce does not show such a price as a sale. The message now says so and tells you what to do.

= 1.5.0 =
* The lists of products (needs attention, problems, warnings, tips, all) are now buttons that are easy to see and tap.
* When no product needs attention, the report says so instead of leaving an empty space.
* Numbers and dates use the digits of your language, such as Persian. SKUs and links stay as they are.
* Persian: SKU is explained as a product code.

= 1.4.0 =
* New: hide a kind of tip that does not matter for your shop. Hidden tips are listed at the bottom of the report and can be shown again.
* Problems and warnings cannot be hidden.

= 1.3.0 =
* A clearer report: it starts with how your shop is doing, then groups what was found into problems, warnings and tips.
* When there is nothing urgent, the report says so and shows the tips, instead of an empty list.
* Each kind of issue is explained once, with its products below it. Other things found for a product are folded away.
* An "Edit product" button and a small picture for every product.
* A progress bar while products are checked.
* On a phone, each product is a card, so nothing scrolls sideways.

= 1.2.0 =
* New warning: text left over from an AI chatbot in a description (English and Persian).
* New tip: the buy button of an external product goes to a search page.
* Products with the same name: the tip now shows the SKUs and says how to tell the products apart.
* The tip for external products without a price no longer says that the buy button works. The plugin does not open links.
* After updating, click "Check all products" once to use the new checks.

= 1.1.0 =
* Names used by the plugin (settings, filters, page elements) now start with `catalogcheckup` instead of `ccu`, so they cannot clash with another plugin. If you use the filters, rename them: `catalogcheckup_product_facts`, `catalogcheckup_product_issues`, `catalogcheckup_issue_message`.
* After updating from 1.0.0, click "Check all products" once to fill the report again.

= 1.0.0 =
* First release.
