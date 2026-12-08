# Example: custom product type

Controls product types during the cobby import and export:

- **Export** (`cobby_catalog_product_export_after`): virtual products are shown as simple products in cobby.
- **Import** (`cobby_import_product_import_before`): existing products keep the type stored in the shop,
  new products whose SKU starts with `foo` are created as virtual products.

Adjust `VIRTUAL_SKU_PREFIX` and the rules in `Model/Observer.php` to your needs.

Install: Composer, or copy `src/app` into the shop's `app` folder and run `composer dump-autoload && ./maho cache:flush`.

See [docs/recipes.md](../../docs/recipes.md) and [docs/events.md](../../docs/events.md).
