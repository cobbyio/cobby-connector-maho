---
title: Developer documentation – Maho
description: API reference, events and example extensions for the cobby connector for Maho.
---

The cobby connector adds a JSON-RPC API to Maho that cobby uses to read and write the
catalog, and dispatches events that let your own extensions change the data on the way.

| Document | Content |
|---|---|
| [openapi.json](./openapi.json) | API reference (OpenAPI 3.1) with request and response examples. Import it into Postman, Insomnia, Bruno, … |
| [events.md](./events.md) | All events of the connector with payload and observer example |
| [recipes.md](./recipes.md) | Typical extensions, step by step |
| [testing.md](./testing.md) | Run the examples against your own test shop: setup, test data, checking results |
| [../examples](../examples) | Complete, installable example modules |

`openapi.json` and `events.md` are generated from the connector source (`api.xml`, the API models and the
`dispatchEvent()` calls) – they always match the version of this connector.

## Calling the API

The connector uses Maho's web service API (`api/…`) with its own JSON-RPC adapter:

```
POST {shopUrl}/index.php/api/cobby/json
Content-Type: application/json
```

1. Create an API user: *System → API → SOAP / XML-RPC (legacy) → Roles* (role with resource **cobby**) and
   *→ Users* (user name + API key, assigned to that role).
2. Log in – the result is the session ID:

   ```json
   {"method": "login", "params": ["<api-user>", "<api-key>"], "id": 1}
   ```

3. Call a method – `params` is `[session, apiPath, [arguments]]`:

   ```json
   {"method": "call", "params": ["<session>", "cobby_core_store.export", []], "id": 1}
   ```

   ```bash
   curl -s https://shop.example.com/index.php/api/cobby/json \
     -H 'Content-Type: application/json' \
     -d '{"method":"call","params":["<session>","cobby_queue.getMaxQueueId",[]],"id":1}'
   ```

Errors come back as JSON-RPC `error` object with HTTP status 200, e.g. an expired session:
`{"error": {"code": 5, "message": "Session expired. Try to relogin."}}` – log in again.

> **`index.php` is required.** Maho's own API platform handles `/api/*`; without `index.php`
> (`/api/cobby/json`) the request ends in a 404 `No route found`.

### One URL per method in the reference

JSON-RPC has a single endpoint, OpenAPI needs one path per operation. The reference therefore lists each
method under `…/api/cobby/json/method/<apiPath>`. Maho ignores the extra path segments, so these URLs
work as-is (e.g. in the "Try it" playground or after a Postman import). What is executed is **only** the
method in the body (`params[1]`), not the one in the URL.

## Extending the connector

Observers are registered in your module's `config.xml` under `global/events` – see [events.md](./events.md).
Events with a `transport` object (`Varien_Object`) let you change data: read it with `getRows()` /
`getData()`, write it back with `setRows()` / `setData()`. The connector continues with whatever is
stored in the transport object after the event.

Changes made outside of cobby (custom import scripts, ERP connectors, …) must be reported to cobby so it
can refresh its data – see `cobby_handle_changes` in [events.md](./events.md#events-the-connector-listens-to).
