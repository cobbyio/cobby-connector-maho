---
title: Events – Maho
description: Events dispatched by the cobby connector for Maho, with payload and observer examples.
generated: scripts/docs/generate.py (do not edit by hand)
---

The cobby connector dispatches events during import and export. An extension can observe them to
**change data** (events with a `transport` object) or to **react to changes** (events with `products`).

Rule of thumb: for events with `transport`, the connector continues with the data stored in the
transport object after the event. Whatever an observer writes back changes the import or export result.

## Overview

| Event | Payload | Purpose |
|---|---|---|
| [`cobby_import_product_started`](#cobby_import_product_started) | – | A product import run starts. |
| [`cobby_import_product_import_before`](#cobby_import_product_import_before) | `transport` | Change product rows before they are imported. |
| [`cobby_import_product_import_after`](#cobby_import_product_import_after) | `transport` | Product rows were saved. |
| [`catalog_product_import_finish_before`](#catalog_product_import_finish_before) | `adapter` | Magento standard import event, dispatched by cobby's product import entity. |
| [`cobby_import_product_category_import_before`](#cobby_import_product_category_import_before) | `products` | Category assignments are about to change. |
| [`cobby_import_product_category_import_after`](#cobby_import_product_category_import_after) | `products`, `categories` | Category assignments were changed. |
| [`cobby_import_product_stock_import_before`](#cobby_import_product_stock_import_before) | `products` | Stock data is about to be imported. |
| [`cobby_import_product_stock_import_after`](#cobby_import_product_stock_import_after) | `products` | Stock data was imported. |
| [`cobby_import_product_media_import_before`](#cobby_import_product_media_import_before) | `products` | Images / media gallery are about to be imported. |
| [`cobby_import_product_media_import_after`](#cobby_import_product_media_import_after) | `products` | Images / media gallery were imported. |
| [`cobby_import_product_link_import_before`](#cobby_import_product_link_import_before) | `products` | Related / up-sell / cross-sell links are about to be imported. |
| [`cobby_import_product_link_import_after`](#cobby_import_product_link_import_after) | `products` | Product links were imported. |
| [`cobby_import_product_grouped_import_before`](#cobby_import_product_grouped_import_before) | `products` | Grouped product associations are about to be imported. |
| [`cobby_import_product_grouped_import_after`](#cobby_import_product_grouped_import_after) | `products` | Grouped product associations were imported. |
| [`cobby_import_product_configurable_import_before`](#cobby_import_product_configurable_import_before) | `products` | Configurable product data (super attributes, children) is about to be imported. |
| [`cobby_import_product_configurable_import_after`](#cobby_import_product_configurable_import_after) | `products` | Configurable product data was imported. |
| [`cobby_import_product_bundleoption_import_before`](#cobby_import_product_bundleoption_import_before) | `products` | Bundle options are about to be imported. |
| [`cobby_import_product_bundleoption_import_after`](#cobby_import_product_bundleoption_import_after) | `products` | Bundle options were imported. |
| [`cobby_import_product_customoption_import_before`](#cobby_import_product_customoption_import_before) | `products` | Custom options are about to be imported. |
| [`cobby_import_product_customoption_import_after`](#cobby_import_product_customoption_import_after) | `products` | Custom options were imported. |
| [`cobby_import_product_tierprice_import_before`](#cobby_import_product_tierprice_import_before) | `products` | Tier prices are about to be imported. |
| [`cobby_import_product_tierprice_import_after`](#cobby_import_product_tierprice_import_after) | `products` | Tier prices were imported. |
| [`cobby_import_product_groupprice_import_before`](#cobby_import_product_groupprice_import_before) | `products` | Group prices are about to be imported (Magento 1 only). |
| [`cobby_import_product_groupprice_import_after`](#cobby_import_product_groupprice_import_after) | `products` | Group prices were imported (Magento 1 only). |
| [`cobby_import_product_url_import_before`](#cobby_import_product_url_import_before) | `products` | URL keys are about to be imported. |
| [`cobby_import_product_url_import_after`](#cobby_import_product_url_import_after) | `products` | URL keys were imported. |
| [`cobby_import_product_finished`](#cobby_import_product_finished) | `entities` | A product import run is complete. |
| [`cobby_catalog_product_export_ids_before`](#cobby_catalog_product_export_ids_before) | – | cobby starts reading the list of all product IDs. |
| [`cobby_catalog_product_export_ids_after`](#cobby_catalog_product_export_ids_after) | – | The product ID list was loaded. |
| [`cobby_catalog_product_export_before`](#cobby_catalog_product_export_before) | `products` | A batch of products is about to be exported. |
| [`cobby_catalog_product_export_after`](#cobby_catalog_product_export_after) | `transport` | Change exported product data before cobby receives it. |
| [`cobby_catalog_product_attribute_export_after`](#cobby_catalog_product_attribute_export_after) | `attribute`, `transport` | Change an attribute definition before cobby receives it. |
| [`cobby_catalog_product_attribute_option_export_after`](#cobby_catalog_product_attribute_option_export_after) | `attribute`, `transport` | Change the options of an attribute before cobby receives them. |
| [`cobby_clean_product_cache`](#cobby_clean_product_cache) | `product` | cobby asks the shop to purge the cache of a product. |
| [`cobby_clean_category_cache`](#cobby_clean_category_cache) | `category` | cobby asks the shop to purge the cache of a category. |

## Product import

### cobby_import_product_started

A product import run starts.

cobby calls the import start method once before it sends the batches of an import run. Use it to prepare state (e.g. disable expensive observers) for the whole run.

**Dispatched by:** `cobby_import_product.start`

No payload.

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_started>
                <observers>
                    <vendor_module_cobby_import_product_started>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductStarted</method>
                    </vendor_module_cobby_import_product_started>
                </observers>
            </cobby_import_product_started>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductStarted(Varien_Event_Observer $observer)
    {
        // no payload
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Api.php:188`

### cobby_import_product_import_before

Change product rows before they are imported.

The most powerful import hook. The transport object holds the rows of the batch, the product types that will be initialised and the SKUs used in the batch. Whatever the observer writes back is imported. Use it to rewrite values, to switch product types or to add/remove rows.

**Dispatched by:** `cobby_import_product.importProducts`

| Payload | Type | Description |
|---|---|---|
| `transport` | Varien_Object | `getRows()` / `setRows()`: product rows (`sku`, `_type`, `_attribute_set`, `_store`, `_id` for existing products, attribute codes). `getTypeModels()` / `setTypeModels()`: product types to initialise. `getUsedSkus()` / `setUsedSkus()`: SKUs of the batch. |

**Example payload:**

```json
{
  "rows": [
    {
      "sku": "ams000",
      "_attribute_set": "Shoes",
      "_type": "simple",
      "_store": "",
      "_id": "355",
      "meta_title": "meta"
    }
  ],
  "type_models": [
    "simple"
  ],
  "used_skus": [
    "ams000"
  ]
}
```

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_import_before>
                <observers>
                    <vendor_module_cobby_import_product_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductImportBefore</method>
                    </vendor_module_cobby_import_product_import_before>
                </observers>
            </cobby_import_product_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductImportBefore(Varien_Event_Observer $observer)
    {
        $transport = $observer->getEvent()->getTransport();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Api.php:52`

### cobby_import_product_import_after

Product rows were saved.

Same transport object as `cobby_import_product_import_before`, after the rows were written.

**Dispatched by:** `cobby_import_product.importProducts`

| Payload | Type | Description |
|---|---|---|
| `transport` | Varien_Object | Same object as in `cobby_import_product_import_before`. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_import_after>
                <observers>
                    <vendor_module_cobby_import_product_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductImportAfter</method>
                    </vendor_module_cobby_import_product_import_after>
                </observers>
            </cobby_import_product_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductImportAfter(Varien_Event_Observer $observer)
    {
        $transport = $observer->getEvent()->getTransport();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Api.php:73`

### catalog_product_import_finish_before

Magento standard import event, dispatched by cobby's product import entity.

Same event Magento's ImportExport module dispatches. Extensions that already react to Magento imports (URL rewrites, search indexers) therefore also react to cobby imports.

**Dispatched by:** `cobby_import_product.importProducts`

| Payload | Type | Description |
|---|---|---|
| `adapter` | Cobby_Connector_Model_Import_Entity_Product | Import entity; `getAffectedEntityIds()` etc. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <catalog_product_import_finish_before>
                <observers>
                    <vendor_module_catalog_product_import_finish_before>
                        <class>vendor_module/observer</class>
                        <method>catalogProductImportFinishBefore</method>
                    </vendor_module_catalog_product_import_finish_before>
                </observers>
            </catalog_product_import_finish_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function catalogProductImportFinishBefore(Varien_Event_Observer $observer)
    {
        $adapter = $observer->getEvent()->getAdapter();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Entity/Product.php:188`

### cobby_import_product_category_import_before

Category assignments are about to change.

**Dispatched by:** `cobby_import_product.updateCategoryAssociations`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of products whose category assignments change. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_category_import_before>
                <observers>
                    <vendor_module_cobby_import_product_category_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductCategoryImportBefore</method>
                    </vendor_module_cobby_import_product_category_import_before>
                </observers>
            </cobby_import_product_category_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductCategoryImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Category.php:112`

### cobby_import_product_category_import_after

Category assignments were changed.

**Dispatched by:** `cobby_import_product.updateCategoryAssociations`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of products whose category assignments changed. |
| `categories` | int[] | IDs of categories that got or lost products. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_category_import_after>
                <observers>
                    <vendor_module_cobby_import_product_category_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductCategoryImportAfter</method>
                    </vendor_module_cobby_import_product_category_import_after>
                </observers>
            </cobby_import_product_category_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductCategoryImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
        $categories = $observer->getEvent()->getCategories();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Category.php:127`

### cobby_import_product_stock_import_before

Stock data is about to be imported.

**Dispatched by:** `cobby_import_product.updateStock`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_stock_import_before>
                <observers>
                    <vendor_module_cobby_import_product_stock_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductStockImportBefore</method>
                    </vendor_module_cobby_import_product_stock_import_before>
                </observers>
            </cobby_import_product_stock_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductStockImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Stock.php:67`

### cobby_import_product_stock_import_after

Stock data was imported.

**Dispatched by:** `cobby_import_product.updateStock`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products whose stock was written. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_stock_import_after>
                <observers>
                    <vendor_module_cobby_import_product_stock_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductStockImportAfter</method>
                    </vendor_module_cobby_import_product_stock_import_after>
                </observers>
            </cobby_import_product_stock_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductStockImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Stock.php:144`

### cobby_import_product_media_import_before

Images / media gallery are about to be imported.

**Dispatched by:** `cobby_import_product.updateMedia`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_media_import_before>
                <observers>
                    <vendor_module_cobby_import_product_media_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductMediaImportBefore</method>
                    </vendor_module_cobby_import_product_media_import_before>
                </observers>
            </cobby_import_product_media_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductMediaImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Media.php:111`

### cobby_import_product_media_import_after

Images / media gallery were imported.

Good place to trigger image resizing or CDN invalidation.

**Dispatched by:** `cobby_import_product.updateMedia`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_media_import_after>
                <observers>
                    <vendor_module_cobby_import_product_media_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductMediaImportAfter</method>
                    </vendor_module_cobby_import_product_media_import_after>
                </observers>
            </cobby_import_product_media_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductMediaImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Media.php:119`

### cobby_import_product_link_import_before

Related / up-sell / cross-sell links are about to be imported.

**Dispatched by:** `cobby_import_product.updateLink`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products and of the linked products. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_link_import_before>
                <observers>
                    <vendor_module_cobby_import_product_link_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductLinkImportBefore</method>
                    </vendor_module_cobby_import_product_link_import_before>
                </observers>
            </cobby_import_product_link_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductLinkImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Link.php:84`

### cobby_import_product_link_import_after

Product links were imported.

**Dispatched by:** `cobby_import_product.updateLink`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products and of the linked products. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_link_import_after>
                <observers>
                    <vendor_module_cobby_import_product_link_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductLinkImportAfter</method>
                    </vendor_module_cobby_import_product_link_import_after>
                </observers>
            </cobby_import_product_link_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductLinkImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Link.php:150`

### cobby_import_product_grouped_import_before

Grouped product associations are about to be imported.

**Dispatched by:** `cobby_import_product.updateGroupedProductAssociations`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the grouped products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_grouped_import_before>
                <observers>
                    <vendor_module_cobby_import_product_grouped_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductGroupedImportBefore</method>
                    </vendor_module_cobby_import_product_grouped_import_before>
                </observers>
            </cobby_import_product_grouped_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductGroupedImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Grouped.php:51`

### cobby_import_product_grouped_import_after

Grouped product associations were imported.

**Dispatched by:** `cobby_import_product.updateGroupedProductAssociations`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the grouped products that changed. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_grouped_import_after>
                <observers>
                    <vendor_module_cobby_import_product_grouped_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductGroupedImportAfter</method>
                    </vendor_module_cobby_import_product_grouped_import_after>
                </observers>
            </cobby_import_product_grouped_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductGroupedImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Grouped.php:148`

### cobby_import_product_configurable_import_before

Configurable product data (super attributes, children) is about to be imported.

**Dispatched by:** `cobby_import_product.updateConfigurableProducts`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the configurable products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_configurable_import_before>
                <observers>
                    <vendor_module_cobby_import_product_configurable_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductConfigurableImportBefore</method>
                    </vendor_module_cobby_import_product_configurable_import_before>
                </observers>
            </cobby_import_product_configurable_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductConfigurableImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Configurable.php:136`

### cobby_import_product_configurable_import_after

Configurable product data was imported.

**Dispatched by:** `cobby_import_product.updateConfigurableProducts`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the configurable products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_configurable_import_after>
                <observers>
                    <vendor_module_cobby_import_product_configurable_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductConfigurableImportAfter</method>
                    </vendor_module_cobby_import_product_configurable_import_after>
                </observers>
            </cobby_import_product_configurable_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductConfigurableImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Configurable.php:234`

### cobby_import_product_bundleoption_import_before

Bundle options are about to be imported.

**Dispatched by:** `cobby_import_product.updateBundleOptions`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the bundle products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_bundleoption_import_before>
                <observers>
                    <vendor_module_cobby_import_product_bundleoption_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductBundleoptionImportBefore</method>
                    </vendor_module_cobby_import_product_bundleoption_import_before>
                </observers>
            </cobby_import_product_bundleoption_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductBundleoptionImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Bundleoption.php:37`

### cobby_import_product_bundleoption_import_after

Bundle options were imported.

**Dispatched by:** `cobby_import_product.updateBundleOptions`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the bundle products that changed. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_bundleoption_import_after>
                <observers>
                    <vendor_module_cobby_import_product_bundleoption_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductBundleoptionImportAfter</method>
                    </vendor_module_cobby_import_product_bundleoption_import_after>
                </observers>
            </cobby_import_product_bundleoption_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductBundleoptionImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Bundleoption.php:144`

### cobby_import_product_customoption_import_before

Custom options are about to be imported.

**Dispatched by:** `cobby_import_product.updateCustomOptions`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_customoption_import_before>
                <observers>
                    <vendor_module_cobby_import_product_customoption_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductCustomoptionImportBefore</method>
                    </vendor_module_cobby_import_product_customoption_import_before>
                </observers>
            </cobby_import_product_customoption_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductCustomoptionImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Customoption.php:39`

### cobby_import_product_customoption_import_after

Custom options were imported.

**Dispatched by:** `cobby_import_product.updateCustomOptions`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products that changed. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_customoption_import_after>
                <observers>
                    <vendor_module_cobby_import_product_customoption_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductCustomoptionImportAfter</method>
                    </vendor_module_cobby_import_product_customoption_import_after>
                </observers>
            </cobby_import_product_customoption_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductCustomoptionImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Customoption.php:169`

### cobby_import_product_tierprice_import_before

Tier prices are about to be imported.

**Dispatched by:** `cobby_import_product.updateTierPrices`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_tierprice_import_before>
                <observers>
                    <vendor_module_cobby_import_product_tierprice_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductTierpriceImportBefore</method>
                    </vendor_module_cobby_import_product_tierprice_import_before>
                </observers>
            </cobby_import_product_tierprice_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductTierpriceImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Tierprice.php:30`

### cobby_import_product_tierprice_import_after

Tier prices were imported.

**Dispatched by:** `cobby_import_product.updateTierPrices`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products that changed. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_tierprice_import_after>
                <observers>
                    <vendor_module_cobby_import_product_tierprice_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductTierpriceImportAfter</method>
                    </vendor_module_cobby_import_product_tierprice_import_after>
                </observers>
            </cobby_import_product_tierprice_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductTierpriceImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Tierprice.php:69`

### cobby_import_product_groupprice_import_before

Group prices are about to be imported (Magento 1 only).

**Dispatched by:** `cobby_import_product.updateGroupPrices`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_groupprice_import_before>
                <observers>
                    <vendor_module_cobby_import_product_groupprice_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductGrouppriceImportBefore</method>
                    </vendor_module_cobby_import_product_groupprice_import_before>
                </observers>
            </cobby_import_product_groupprice_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductGrouppriceImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Groupprice.php:33`

### cobby_import_product_groupprice_import_after

Group prices were imported (Magento 1 only).

**Dispatched by:** `cobby_import_product.updateGroupPrices`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_groupprice_import_after>
                <observers>
                    <vendor_module_cobby_import_product_groupprice_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductGrouppriceImportAfter</method>
                    </vendor_module_cobby_import_product_groupprice_import_after>
                </observers>
            </cobby_import_product_groupprice_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductGrouppriceImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Groupprice.php:72`

### cobby_import_product_url_import_before

URL keys are about to be imported.

**Dispatched by:** `cobby_import_product.updateUrl`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products in the batch. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_url_import_before>
                <observers>
                    <vendor_module_cobby_import_product_url_import_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductUrlImportBefore</method>
                    </vendor_module_cobby_import_product_url_import_before>
                </observers>
            </cobby_import_product_url_import_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductUrlImportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Url.php:49`

### cobby_import_product_url_import_after

URL keys were imported.

Good place to regenerate URL rewrites with a third-party URL module.

**Dispatched by:** `cobby_import_product.updateUrl`

| Payload | Type | Description |
|---|---|---|
| `products` | int[] | IDs of the products that changed. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_url_import_after>
                <observers>
                    <vendor_module_cobby_import_product_url_import_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductUrlImportAfter</method>
                    </vendor_module_cobby_import_product_url_import_after>
                </observers>
            </cobby_import_product_url_import_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductUrlImportAfter(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Url.php:64`

### cobby_import_product_finished

A product import run is complete.

Dispatched once after all batches of an import run were sent. Typical use: start follow-up processes (exports, cache warmers, ERP sync) for the touched products.

**Dispatched by:** `cobby_import_product.finish`

| Payload | Type | Description |
|---|---|---|
| `entities` | array | Imported products: `array('sku' => …, 'product_id' => …)` per entry. |

**Example payload:**

```json
{
  "entities": [
    {
      "sku": "ams000",
      "product_id": 355
    }
  ]
}
```

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_import_product_finished>
                <observers>
                    <vendor_module_cobby_import_product_finished>
                        <class>vendor_module/observer</class>
                        <method>cobbyImportProductFinished</method>
                    </vendor_module_cobby_import_product_finished>
                </observers>
            </cobby_import_product_finished>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyImportProductFinished(Varien_Event_Observer $observer)
    {
        $entities = $observer->getEvent()->getEntities();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Import/Product/Api.php:195`

## Product export

### cobby_catalog_product_export_ids_before

cobby starts reading the list of all product IDs.

Dispatched before the paginated product ID list is loaded. Typical use: switch off third-party collection filters (e.g. customer-group catalog permissions) so that cobby sees every product. See the recipe *Disable a third-party product filter during export*.

**Dispatched by:** `cobby_catalog_product.getAllIds`

No payload.

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_catalog_product_export_ids_before>
                <observers>
                    <vendor_module_cobby_catalog_product_export_ids_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyCatalogProductExportIdsBefore</method>
                    </vendor_module_cobby_catalog_product_export_ids_before>
                </observers>
            </cobby_catalog_product_export_ids_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCatalogProductExportIdsBefore(Varien_Event_Observer $observer)
    {
        // no payload
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Catalog/Product/Api.php:47`

### cobby_catalog_product_export_ids_after

The product ID list was loaded.

Counterpart of `cobby_catalog_product_export_ids_before`, e.g. to re-enable filters.

**Dispatched by:** `cobby_catalog_product.getAllIds`

No payload.

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_catalog_product_export_ids_after>
                <observers>
                    <vendor_module_cobby_catalog_product_export_ids_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyCatalogProductExportIdsAfter</method>
                    </vendor_module_cobby_catalog_product_export_ids_after>
                </observers>
            </cobby_catalog_product_export_ids_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCatalogProductExportIdsAfter(Varien_Event_Observer $observer)
    {
        // no payload
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Catalog/Product/Api.php:62`

### cobby_catalog_product_export_before

A batch of products is about to be exported.

Dispatched before cobby loads the product data. Like the IDs event, a good place to disable collection filters.

**Dispatched by:** `cobby_export.exportProducts`

| Payload | Type | Description |
|---|---|---|
| `products` | array | Requested products: product ID → hash cobby already knows (empty string = always export). |

**Example payload:**

```json
{
  "products": {
    "16": "",
    "17": "9f2c…"
  }
}
```

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_catalog_product_export_before>
                <observers>
                    <vendor_module_cobby_catalog_product_export_before>
                        <class>vendor_module/observer</class>
                        <method>cobbyCatalogProductExportBefore</method>
                    </vendor_module_cobby_catalog_product_export_before>
                </observers>
            </cobby_catalog_product_export_before>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCatalogProductExportBefore(Varien_Event_Observer $observer)
    {
        $products = $observer->getEvent()->getProducts();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Export/Entity/Product.php:197`

### cobby_catalog_product_export_after

Change exported product data before cobby receives it.

The transport object holds the exported products keyed by product ID. Change values, hide attributes or map product types – cobby receives what the observer writes back.

**Dispatched by:** `cobby_export.exportProducts`

| Payload | Type | Description |
|---|---|---|
| `transport` | Varien_Object | `getRows()` / `setRows()`: exported products keyed by product ID. Each row has `_entity_id`, `_sku`, `_type`, `_attribute_set`, `_hash`, `_attributes` (per store), `_categories`, `_websites`, … |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_catalog_product_export_after>
                <observers>
                    <vendor_module_cobby_catalog_product_export_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyCatalogProductExportAfter</method>
                    </vendor_module_cobby_catalog_product_export_after>
                </observers>
            </cobby_catalog_product_export_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCatalogProductExportAfter(Varien_Event_Observer $observer)
    {
        $transport = $observer->getEvent()->getTransport();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Export/Entity/Product.php:362`

## Attribute export

### cobby_catalog_product_attribute_export_after

Change an attribute definition before cobby receives it.

Dispatched per attribute by the attribute export (list) and by the attribute info call. Typical use: present a text attribute as dropdown in cobby, change labels or scope.

**Dispatched by:** `cobby_catalog_product_attribute.export`, `cobby_catalog_product_attribute.info`

| Payload | Type | Description |
|---|---|---|
| `attribute` | Mage_Catalog_Model_Resource_Eav_Attribute | The exported attribute. |
| `transport` | Varien_Object | `getData()` / `setData()`: attribute data as sent to cobby (`attribute_id`, `attribute_code`, `frontend_input`, `scope`, `apply_to`, `store_labels`, …; `info` also contains `options`). |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_catalog_product_attribute_export_after>
                <observers>
                    <vendor_module_cobby_catalog_product_attribute_export_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyCatalogProductAttributeExportAfter</method>
                    </vendor_module_cobby_catalog_product_attribute_export_after>
                </observers>
            </cobby_catalog_product_attribute_export_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCatalogProductAttributeExportAfter(Varien_Event_Observer $observer)
    {
        $attribute = $observer->getEvent()->getAttribute();
        $transport = $observer->getEvent()->getTransport();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Catalog/Product/Attribute/Api.php:115`, `src/app/code/community/Cobby/Connector/Model/Catalog/Product/Attribute/Api.php:170`

### cobby_catalog_product_attribute_option_export_after

Change the options of an attribute before cobby receives them.

Dispatched for attributes with options (select, multiselect). Use it to rename, hide or add options.

**Dispatched by:** `cobby_catalog_product_attribute.info`, `cobby_catalog_product_attribute_option.export`

| Payload | Type | Description |
|---|---|---|
| `attribute` | attribute model | The exported attribute. |
| `transport` | Varien_Object | `getOptions()` / `setOptions()`: options with `store_id`, `value`, `label`, `use_default`. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_catalog_product_attribute_option_export_after>
                <observers>
                    <vendor_module_cobby_catalog_product_attribute_option_export_after>
                        <class>vendor_module/observer</class>
                        <method>cobbyCatalogProductAttributeOptionExportAfter</method>
                    </vendor_module_cobby_catalog_product_attribute_option_export_after>
                </observers>
            </cobby_catalog_product_attribute_option_export_after>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCatalogProductAttributeOptionExportAfter(Varien_Event_Observer $observer)
    {
        $attribute = $observer->getEvent()->getAttribute();
        $transport = $observer->getEvent()->getTransport();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Catalog/Product/Attribute/Api.php:269`, `src/app/code/community/Cobby/Connector/Model/Catalog/Product/Attribute/Option/Api.php:29`

## Cache

### cobby_clean_product_cache

cobby asks the shop to purge the cache of a product.

Dispatched once per product by the cache purge method. Hook in a full page cache / Varnish purge here.

**Dispatched by:** `cobby_cache.purgeProducts`

| Payload | Type | Description |
|---|---|---|
| `product` | Mage_Catalog_Model_Product | Loaded product. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_clean_product_cache>
                <observers>
                    <vendor_module_cobby_clean_product_cache>
                        <class>vendor_module/observer</class>
                        <method>cobbyCleanProductCache</method>
                    </vendor_module_cobby_clean_product_cache>
                </observers>
            </cobby_clean_product_cache>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCleanProductCache(Varien_Event_Observer $observer)
    {
        $product = $observer->getEvent()->getProduct();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Cache/Api.php:65`

### cobby_clean_category_cache

cobby asks the shop to purge the cache of a category.

Dispatched once per category by the cache purge method.

**Dispatched by:** `cobby_cache.purgeCategories`

| Payload | Type | Description |
|---|---|---|
| `category` | Mage_Catalog_Model_Category | Loaded category. |

<details>
<summary>Observer example</summary>

```xml
<!-- app/code/local/Vendor/Module/etc/config.xml -->
<config>
    <global>
        <events>
            <cobby_clean_category_cache>
                <observers>
                    <vendor_module_cobby_clean_category_cache>
                        <class>vendor_module/observer</class>
                        <method>cobbyCleanCategoryCache</method>
                    </vendor_module_cobby_clean_category_cache>
                </observers>
            </cobby_clean_category_cache>
        </events>
    </global>
</config>
```

```php
class Vendor_Module_Model_Observer
{
    public function cobbyCleanCategoryCache(Varien_Event_Observer $observer)
    {
        $category = $observer->getEvent()->getCategory();
    }
}
```

</details>

Source: `src/app/code/community/Cobby/Connector/Model/Cache/Api.php:39`

## Events the connector listens to

Your extension can dispatch these events to inform cobby.

### cobby_handle_changes

Tell cobby that your extension changed data **without** Magento's model events (e.g. direct SQL). cobby queues the change and syncs the entities. For `product` the connector also updates the product hashes.

| Payload | Type | Description |
|---|---|---|
| `entity` | string | Entity type, e.g. `product`, `category`, `stock`. |
| `action` | string | Action, e.g. `save`, `delete`. |
| `ids` | int[] | Entity IDs. |
| `context` | string | Free text that identifies the source, e.g. `my_erp_import`. |
| `username` | string | Optional user name shown in cobby. |

```php
Mage::dispatchEvent('cobby_handle_changes', array(
    'entity'   => 'product',
    'action'   => 'save',
    'ids'      => array(1, 2, 3),
    'context'  => 'my_erp_import',
    'username' => 'erp',
));
```
