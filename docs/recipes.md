---
title: Recipes – Maho
description: Typical extensions of the cobby connector for Maho, step by step.
---

All recipes are plain Maho (Magento 1) modules with an observer. The complete code is in [`../examples`](../examples);
the events and their payload are documented in [events.md](./events.md).

> **Installing an example on Maho:** require it with Composer (each example has a `composer.json`), or copy
> its `src/app` folder into the shop's `app` folder. When copying, rebuild the autoloader afterwards –
> Maho loads classes through Composer's class map:
>
> ```bash
> composer dump-autoload && ./maho cache:flush
> ```

## Change product data during the import

**Example:** [`examples/custom-product-type`](../examples/custom-product-type)

cobby sends product rows to `cobby_import_product.importProducts`. Before they are saved the connector
dispatches `cobby_import_product_import_before` with a `transport` object:

| Key | Content |
|---|---|
| `rows` | Product rows as sent by cobby (`sku`, `_id` for existing products, `_type`, `_attribute_set`, attribute values …) |
| `type_models` | Product types used in this batch – add every type you set in `rows` |
| `used_skus` | SKUs of the batch |

The example keeps the type stored in Magento for existing products and creates new products whose SKU
starts with `foo` as virtual products:

```php
public function importBefore(Varien_Event_Observer $observer)
{
    $transport = $observer->getEvent()->getTransport();
    $rows = $transport->getRows();
    $typeModels = $transport->getTypeModels();

    foreach ($rows as $index => $row) {
        if (empty($row['_id']) && strpos($row['sku'], 'foo') === 0) {
            $rows[$index]['_type'] = 'virtual';
            if (!in_array('virtual', $typeModels)) {
                $typeModels[] = 'virtual';
            }
        }
    }

    $transport->setRows($rows);
    $transport->setTypeModels($typeModels);
}
```

Register the observer in `config.xml`:

```xml
<global>
    <events>
        <cobby_import_product_import_before>
            <observers>
                <vendor_module>
                    <class>vendor_module/observer</class>
                    <method>importBefore</method>
                </vendor_module>
            </observers>
        </cobby_import_product_import_before>
    </events>
</global>
```

The same pattern works for stock, prices, images, categories, links, … – every `*_import_before` event
with a `transport` object (see [events.md](./events.md)).

## Change what cobby sees

**Example:** [`examples/custom-product-type`](../examples/custom-product-type) (`exportAfter`)

`cobby_catalog_product_export_after` contains the exported products keyed by product ID
(`transport->getRows()`). Change values, remove fields or add your own before cobby receives them:

```php
public function exportAfter(Varien_Event_Observer $observer)
{
    $transport = $observer->getEvent()->getTransport();
    $rows = $transport->getRows();

    foreach ($rows as $productId => $row) {
        if ($row['_type'] == 'virtual') {
            $rows[$productId]['_type'] = 'simple';
        }
    }

    $transport->setRows($rows);
}
```

Attributes and attribute options can be changed the same way with
`cobby_catalog_product_attribute_export_after` and `cobby_catalog_product_attribute_option_export_after`.

## Make all products visible to cobby

**Example:** [`examples/disable-product-filter`](../examples/disable-product-filter)

Some extensions filter product collections, e.g. per customer group or website. cobby then misses products
in its export. Switch the filter off when cobby reads products – observe
`cobby_catalog_product_export_ids_before` (list of all product IDs) and
`cobby_catalog_product_export_before` (product export).

The example does this for *Amasty Customer Group Catalog*, which skips its filter while the registry key
`amgroupcat_fetching_category` is set:

```php
public function disableGroupcatFilter(Varien_Event_Observer $observer)
{
    if (!Mage::registry('amgroupcat_fetching_category')) {
        Mage::register('amgroupcat_fetching_category', true);
    }
}
```

## Report changes that bypass Magento's models

cobby learns about changes through Magento's model events. If your extension writes to the database
directly (bulk SQL, ERP import, …), tell cobby which entities changed:

```php
Mage::dispatchEvent('cobby_handle_changes', array(
    'entity'   => 'product',          // product, category, stock, …
    'action'   => 'save',             // save, delete
    'ids'      => $productIds,
    'context'  => 'my_erp_import',    // shown in cobby
    'username' => 'erp',              // optional
));
```

The connector writes the change to its queue, notifies cobby and – for products – marks them as changed
so the next export includes them.

## Run something after a cobby import

`cobby_import_product_finished` is dispatched once at the end of an import run, with the imported products
(`entities`: `sku`, `product_id`). Use it to start follow-up work, e.g. an ERP sync or cache warming:

```php
public function afterCobbyImport(Varien_Event_Observer $observer)
{
    $productIds = array();
    foreach ($observer->getEvent()->getEntities() as $entity) {
        $productIds[] = $entity['product_id'];
    }
    // … your follow-up work
}
```

Note: cobby calls the API in batches. `*_import_before` / `*_import_after` are dispatched per batch,
`cobby_import_product_started` / `cobby_import_product_finished` once per run.
