---
title: Testing the API – Maho
description: Run the API examples against your own test shop – setup, test data, requests and how to check the results.
---

Every request and response example in the [API reference](./openapi.json) was executed and checked against a
test shop with the test products described below. This page shows how to do the same: to understand the
API, to try requests while you build an extension, or to check that your extension does not break cobby.

> **Use a test shop.** Most requests write data (products, prices, stock, …). Never run them against a
> live shop.

## 1. Test shop with the connector

1. A Maho shop, ideally with sample data.
2. Install the connector with Composer (from Packagist, or from a local checkout as path repository), then
   run the setup scripts:

   ```bash
   composer config repositories.cobby-connector '{"type":"path","url":"/path/to/cobby-connector-maho"}'
   composer require cobbyio/cobby-connector-maho:'*'
   ./maho migrate && ./maho cache:flush
   ```

3. Create an API user with access to the cobby resources: *System → API → SOAP / XML-RPC (legacy) → Roles*
   (role with resource **cobby**) and *→ Users* (e.g. user `doctest`, API key `doctest123456`, assigned to
   that role).

4. Optional – only needed to see entries in the change queue: the connector records changes only when a
   cobby service URL is configured (cobby sets it when it connects the shop). In a test shop set a dummy URL;
   notifications to it simply fail:

   ```bash
   ./maho config:set cobby/settings/base_url "http://127.0.0.1:9/" && ./maho cache:flush
   ```

## 2. Log in

```bash
SHOP=http://localhost        # your test shop – keep index.php in the URLs, Maho answers /api/* itself
curl -s $SHOP/index.php/api/cobby/json -H 'Content-Type: application/json' \
  -d '{"method":"login","params":["doctest","doctest123456"],"id":1}'
# {"result":"7d7e1b27…","id":"1"}  -> the session ID
```

Every other request is a `call` with the session ID, the method name and the arguments:

```bash
SESSION=7d7e1b27…
curl -s $SHOP/index.php/api/cobby/json -H 'Content-Type: application/json' \
  -d '{"method":"call","params":["'$SESSION'","cobby_core_store.export",[]],"id":1}'
```

The reference lists each method under `…/api/cobby/json/method/<method>` – the shop ignores the part after
`json`, so you can also send the requests to these URLs (handy in Postman). Sessions expire after the
*Client Session Timeout* (*System → Configuration → Magento Core API*); then log in again.

**Postman / Insomnia / Bruno:** import [openapi.json](./openapi.json), set the variable `baseUrl` to your shop
and send *Log in and obtain a session* first; replace `<session>` in the other requests with the result.

## 3. Test data

The examples refer to six test products. Create them once with a single import request – they are not
visible in the storefront (`visibility` 1):

| SKU | Type | Used by |
|---|---|---|
| `cobby-doc-simple1`, `cobby-doc-simple2`, `cobby-doc-simple3` | simple, with a `color` value | most product requests |
| `cobby-doc-configurable` | configurable (super attribute `color`, children simple1 + simple2) | configurable |
| `cobby-doc-grouped` | grouped (children simple1 + simple2) | grouped |
| `cobby-doc-bundle` | bundle (selections simple1 + simple2) | bundle |

```json
{"method": "call", "params": ["<session>", "cobby_import_product.importProducts", [
  [
    {"sku": "cobby-doc-simple1", "_type": "simple", "_attribute_set": "<set with color>", "_store": "",
     "_product_websites": "base", "name": "cobby doc simple 1", "description": "cobby doc simple 1",
     "short_description": "cobby doc simple 1", "status": "1", "visibility": "1", "tax_class_id": "2",
     "price": "10", "weight": "1", "color": "<option ID>"},
    "… cobby-doc-simple2 / -simple3 the same, cobby-doc-configurable / -grouped without color,",
    "… cobby-doc-bundle with price_type, sku_type, weight_type, price_view, shipment_type = \"0\""
  ],
  ["simple", "configurable", "grouped", "bundle"],
  ["cobby-doc-simple1", "cobby-doc-simple2", "cobby-doc-simple3",
   "cobby-doc-configurable", "cobby-doc-grouped", "cobby-doc-bundle"],
  "test-data"
]], "id": 1}
```

Then give them a stock item (`cobby_import_product.updateStock`, see the reference) – real products always
have one, and Magento's own models expect it.

The response contains the `entity_id` of every product. The examples in the reference use the IDs of our
test shop (and its attribute, category and option IDs) – **replace them with the IDs of your shop.**
`cobby_catalog_product.getAllIds`, `cobby_catalog_product_attribute.export`,
`cobby_catalog_product_attribute_option.export` and `cobby_catalog_category.export` give you these IDs.

## 4. Run the requests

Each operation in the reference has a tested request and the real response. A sensible order:

1. **Read** – attribute sets, attributes, options, categories, websites, store views, configuration
   (`*.export`). They change nothing.
2. **Import run** – `cobby_import_product.start`, then the update requests (`importProducts`, `updateStock`,
   `updateCategoryAssociations`, `updateLink`, `updateConfigurableProducts`,
   `updateGroupedProductAssociations`, `updateBundleOptions`, `updateCustomOptions`, `updateTierPrices`,
   `updateGroupPrices`, `updateMedia`, `updateUrl`), then `cobby_import_product.finish`. This is how cobby
   sends changes from Excel; your observers for the `*_import_before/after` events run here.
3. **Export** – `cobby_export.exportProducts` shows the products the way cobby reads them, including what
   your `cobby_catalog_product_export_after` observer changed.

### Check the result

| Request is OK when … | Otherwise |
|---|---|
| the response has `result` and no `error` | `error.code` 5 = session expired (log in again), 2 = access denied, 1 = error in the shop (message) |
| no row has `errors` with entries (imports report problems per product) | e.g. `"attribute_code": "color", "message": "Possible options are: …"` |
| `error_code` is `null` / missing (options, URL keys) | e.g. option already exists, URL key already used |

Some requests return an empty list on success (`updateTierPrices`, `updateGroupPrices`, cache purge).
Check the data in the shop or export the product.

### Requests with side effects

| Request | Effect | Undo |
|---|---|---|
| `cobby_catalog_product.updateSkus` | renames the product | same request with the old SKU |
| `cobby_catalog_product.updateWebsites` | adds / removes websites | same request with `add` / `remove` swapped |
| `cobby_core_setup.import` | **changes the cobby service URL – disconnects the shop from cobby** | send the previous URL (`cobby_core_setup.export`) |
| `cobby_core_config.active` | enables / disables the connector | send the previous value |
| `cobby_indexer.changeStatus` | changes the status of an indexer | send the previous status (`cobby_indexer.export`) |
| `cobby_queue.reset` | deletes the change queue | – |
| `cobby_catalog_product_attribute_option.import` | creates options / changes labels | use your own test option, not the shop's |

## Good to know

- **Select / multiselect values** are sent as **option IDs**, not labels
  (`cobby_catalog_product_attribute_option.export`).
- A product can only use attributes of its **attribute set** – e.g. a configurable needs its super attribute
  (`color`) in the set.
- Product IDs are used as **object keys** in many requests (`{"355": {…}}`).
- Requests are processed per batch; `start` / `finish` mark the import run (see the events
  `cobby_import_product_started` / `_finished`).
