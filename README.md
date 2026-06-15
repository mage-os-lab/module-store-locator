# MageOS_StoreLocator

Store Locator for Mage-OS / Magento 2. Provides an admin-managed list of physical
stores and a configurable storefront page that plots them on a map (Google Maps or
OpenStreetMap), with text search and "use my location" geolocation.

## Features

- **Admin CRUD** under *Stores → Store Locator → Manage Stores* (grid + form with
  address, geo coordinates, per-day opening hours and store-view visibility).
- **System configuration** under *Stores → Configuration → Store Locator*: map
  provider, Google API key, default zoom, search radius, distance unit, geolocation
  toggle, default opening hours and recurring holiday closing days.
- **Dual map provider**: Google Maps (requires an API key) or Leaflet/OpenStreetMap
  (no key required). Selected in the configuration.
- **Hyvä frontend** (`view/frontend/templates/index.phtml`): Tailwind + Alpine.js.
  Map-library specifics are isolated in `view/frontend/web/js/store-locator-map.js`.
- **Configurable URL**: defaults to `/storelocator`; a custom slug set in the
  configuration is matched by `Controller/Router`.
- **REST API** (`etc/webapi.xml`): search / get / save / delete, guarded by the
  `MageOS_StoreLocator::store` ACL resource.
- **CSP whitelist** (`etc/csp_whitelist.xml`) for the external map domains.

## Installation

The module lives in `app/code/MageOS/StoreLocator`. Enable and upgrade:

```bash
bin/magento module:enable MageOS_StoreLocator
bin/magento setup:upgrade
bin/magento setup:di:compile        # production mode only
bin/magento setup:static-content:deploy   # production mode only
bin/magento cache:flush
```

Installing the module does **not** create any store records. To populate a few
example stores for a demo (opt-in, safe to re-run — existing names are
skipped):

```bash
bin/magento storelocator:demo:create
```

## Configuration

1. *Stores → Configuration → Store Locator → General*: set **Enabled = Yes** and the
   **URL Route**.
2. *Map Settings*: pick the **Map Provider**. For Google Maps add the **API Key**
   (stored encrypted).
3. Visit `/<route>` on the storefront (default `/storelocator`).

## Notes

- The Web API endpoints are all protected by the admin `MageOS_StoreLocator::store`
  resource. Loosen the GET routes to `anonymous` only if a public read API is wanted —
  note that `getList` returns inactive stores too.
- Opening hours are stored as a JSON map (`{"monday":"09:00-18:00", ...}`) in the
  `opening_hours` column.

## Tests

Unit tests live in `Test/Unit`. From the Magento root:

```bash
vendor/bin/phpunit -c dev/tests/unit/phpunit.xml.dist app/code/MageOS/StoreLocator/Test/Unit
```