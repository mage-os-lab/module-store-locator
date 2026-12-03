# Changelog
All notable changes to this project will be documented in this file.

The format is based on [Keep a Changelog](http://keepachangelog.com/en/1.0.0/)
and this project adheres to [Semantic Versioning](http://semver.org/spec/v2.0.0.html).

## 1.3.0
### Added
- Default opening hours and holidays from the configuration are now used: a store without its own hours gets the default hours, and on a holiday (MM-DD) every store is shown as closed.
- Missing Italian translations (grid title, actions, form buttons and fields, configuration labels, messages).

### Fixed
- Admin store edit/new form stuck on the loading spinner (missing form template).
- "All Store Views" listed twice in the store form.

## 1.2.0
### Added
- Optional "Google Map ID" setting and migration to `google.maps.marker.AdvancedMarkerElement`. When a Map ID is configured the storefront uses Advanced Markers (silencing the `google.maps.Marker` deprecation warning); without one it falls back to the classic marker so nothing breaks.

## 1.1.0
### Added
- Hyvä-compatible frontend template (Tailwind + Alpine.js) replacing the Luma-style markup.
- Dedicated map engine `view/frontend/web/js/store-locator-map.js` abstracting Google Maps and Leaflet/OpenStreetMap.
- REST Web API (`etc/webapi.xml`) exposing the store repository (search, get, save, delete).
- CSP whitelist (`etc/csp_whitelist.xml`) for the external map providers.
- Geolocation results now filtered by the configured search radius, with a result summary.
- Opt-in demo data console command `storelocator:demo:create` (does not run on install).
- Italian/English translations (`i18n/it_IT.csv`, `i18n/en_US.csv`).
- Unit tests for `Config`, `Router`, the storefront block helpers and the holidays validator.
- `README.md` with installation and configuration notes.

### Fixed
- Corrected the module `composer.json` description.

## 1.0.0
### Added
- First Commit