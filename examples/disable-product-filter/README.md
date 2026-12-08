# Example: make all products visible to cobby

Some extensions filter product collections – here *Amasty Customer Group Catalog* (`Amasty_Groupcat`),
which hides products per customer group. cobby reads products in an API request without a customer, so
products would be missing in cobby.

The observer sets Amasty's registry flag `amgroupcat_fetching_category` when cobby reads product IDs
(`cobby_catalog_product_export_ids_before`) or exports products (`cobby_catalog_product_export_before`),
which switches the filter off for that request.

Use the same pattern for other extensions that filter collections – set their "skip" flag in these events.

Install: Composer, or copy `src/app` into the shop's `app` folder and run `composer dump-autoload && ./maho cache:flush`.
Requires `Amasty_Groupcat` (declared in `app/etc/modules/Cobby_CompatibilityGroupcat.xml`).

See [docs/recipes.md](../../docs/recipes.md).
