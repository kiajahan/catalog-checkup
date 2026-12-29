# Changelog

Files and dates are on the [releases page](https://github.com/kiajahan/catalog-checkup/releases). Made from `readme.txt` by `tools/build_changelog.py`.

## 1.7.3

- New: Turkish translation in the GitHub edition, by berkhanozturk. Thank you!

## 1.7.2

- Fixed: in shops that use Polylang, the full check and the report left out the products of other languages. Products of every language are checked now, and a translation with the same name is not reported as a duplicate.

## 1.7.1

- Fixed: in the Excel report, a check added by other code could show the text of another product. This started in 1.7.0. The report on the screen and the built-in checks were not affected.

## 1.7.0

- New warning: a published product without a name. A name of only spaces or HTML tags counts as empty too. The report and the Excel file show the product ID (#123) for these products.
- Much faster in big shops: the search for products with the same name runs once per batch instead of once per product.
- The report and the Excel file need much less memory in big shops.

## 1.6.0

- New: "Download for Excel". The report as an Excel file (.xlsx) with one row per thing found, problems first, and links to edit and view each product. You can filter it, print it or send it to someone. Hidden tips are left out.

## 1.5.1

- Fixed: the message about a sale price that is not lower than the regular price gave the wrong reason. WooCommerce does not show such a price as a sale. The message now says so and tells you what to do.

## 1.5.0

- The lists of products (needs attention, problems, warnings, tips, all) are now buttons that are easy to see and tap.
- When no product needs attention, the report says so instead of leaving an empty space.
- Numbers and dates use the digits of your language, such as Persian. SKUs and links stay as they are.
- Persian: SKU is explained as a product code.

## 1.4.0

- New: hide a kind of tip that does not matter for your shop. Hidden tips are listed at the bottom of the report and can be shown again.
- Problems and warnings cannot be hidden.

## 1.3.0

- A clearer report: it starts with how your shop is doing, then groups what was found into problems, warnings and tips.
- When there is nothing urgent, the report says so and shows the tips, instead of an empty list.
- Each kind of issue is explained once, with its products below it. Other things found for a product are folded away.
- An "Edit product" button and a small picture for every product.
- A progress bar while products are checked.
- On a phone, each product is a card, so nothing scrolls sideways.

## 1.2.0

- New warning: text left over from an AI chatbot in a description (English and Persian).
- New tip: the buy button of an external product goes to a search page.
- Products with the same name: the tip now shows the SKUs and says how to tell the products apart.
- The tip for external products without a price no longer says that the buy button works. The plugin does not open links.
- After updating, click "Check all products" once to use the new checks.

## 1.1.0

- Names used by the plugin (settings, filters, page elements) now start with `catalogcheckup` instead of `ccu`, so they cannot clash with another plugin. If you use the filters, rename them: `catalogcheckup_product_facts`, `catalogcheckup_product_issues`, `catalogcheckup_issue_message`.
- After updating from 1.0.0, click "Check all products" once to fill the report again.

## 1.0.0

- First release.
