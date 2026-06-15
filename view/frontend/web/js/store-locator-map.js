/**
 * MageOS Store Locator - map engine.
 *
 * Provider-agnostic wrapper around Google Maps and Leaflet/OpenStreetMap.
 * Exposes a single factory on the global scope so the (CSP-hashed) Alpine
 * component in the template stays free of map-library specifics.
 *
 *   const map = window.mageosSlMap(element, config);
 *   map.addMarkers(stores);   // stores: [{lat,lng,name,_index,...}]
 *   map.fit();                // fit viewport to all markers
 *   map.focus(index);         // pan + open popup for one store
 *   map.panTo(lat, lng);      // recenter
 *   map.setUserMarker(lat, lng);
 *   map.onMarkerClick(fn);    // fn(index) when a marker is clicked
 */
(function () {
    'use strict';

    function escapeHtml(value) {
        return String(value == null ? '' : value)
            .replace(/&/g, '&amp;').replace(/</g, '&lt;').replace(/>/g, '&gt;')
            .replace(/"/g, '&quot;').replace(/'/g, '&#039;');
    }

    function addressOf(store) {
        return [
            store.street,
            [store.postcode, store.city].filter(Boolean).join(' '),
            store.region,
            store.country
        ].filter(Boolean).join(', ');
    }

    function popupHtml(store) {
        var parts = ['<strong>' + escapeHtml(store.name) + '</strong>'];
        var address = addressOf(store);
        if (address) {
            parts.push('<div>' + escapeHtml(address) + '</div>');
        }
        if (store.phone) {
            parts.push('<div><a href="tel:' + escapeHtml(store.phone) + '">' + escapeHtml(store.phone) + '</a></div>');
        }
        if (store.website) {
            parts.push('<div><a href="' + encodeURI(store.website) + '" target="_blank" rel="noopener">'
                + escapeHtml(store.website) + '</a></div>');
        }
        return parts.join('');
    }

    function GoogleEngine(el, config) {
        var options = {
            center: { lat: 41.9028, lng: 12.4964 },
            zoom: config.zoom || 12,
            mapTypeControl: false,
            streetViewControl: false,
            fullscreenControl: false
        };
        // A Map ID is required to use AdvancedMarkerElement; without one we fall
        // back to the (deprecated but functional) classic google.maps.Marker.
        if (config.mapId) {
            options.mapId = config.mapId;
        }
        this.map = new google.maps.Map(el, options);
        this.info = new google.maps.InfoWindow();
        this.markers = [];
        this.userMarker = null;
        this.clickHandler = null;
        this.useAdvanced = !!(config.mapId && google.maps.marker && google.maps.marker.AdvancedMarkerElement);
    }
    GoogleEngine.prototype._position = function (marker) {
        return this.useAdvanced ? marker.position : marker.getPosition();
    };
    GoogleEngine.prototype._open = function (marker) {
        var store = marker.__store;
        this.info.setContent(popupHtml(store));
        this.info.open({ anchor: marker, map: this.map });
        if (this.clickHandler) {
            this.clickHandler(store._index);
        }
    };
    GoogleEngine.prototype.addMarkers = function (stores) {
        var self = this;
        // Advanced markers emit "gmp-click" (and must opt in via gmpClickable);
        // the classic marker still uses "click".
        var clickEvent = this.useAdvanced ? 'gmp-click' : 'click';
        stores.forEach(function (store) {
            var position = { lat: store.lat, lng: store.lng };
            var marker = self.useAdvanced
                ? new google.maps.marker.AdvancedMarkerElement({ position: position, map: self.map, title: store.name, gmpClickable: true })
                : new google.maps.Marker({ position: position, map: self.map, title: store.name });
            marker.__store = store;
            marker.addListener(clickEvent, function () { self._open(marker); });
            self.markers[store._index] = marker;
        });
    };
    GoogleEngine.prototype.fit = function () {
        var self = this;
        var bounds = new google.maps.LatLngBounds();
        var count = 0;
        this.markers.forEach(function (marker) {
            if (marker) { bounds.extend(self._position(marker)); count++; }
        });
        if (count > 1) {
            this.map.fitBounds(bounds);
        } else if (count === 1) {
            this.map.setCenter(bounds.getCenter());
        }
    };
    GoogleEngine.prototype.focus = function (index) {
        var marker = this.markers[index];
        if (!marker) { return; }
        this.map.panTo(this._position(marker));
        this.map.setZoom(Math.max(this.map.getZoom(), 14));
        this._open(marker);
    };
    GoogleEngine.prototype.panTo = function (lat, lng) {
        this.map.panTo({ lat: lat, lng: lng });
    };
    GoogleEngine.prototype.setUserMarker = function (lat, lng) {
        var position = { lat: lat, lng: lng };
        if (this.userMarker) {
            if (this.useAdvanced) { this.userMarker.map = null; } else { this.userMarker.setMap(null); }
        }
        if (this.useAdvanced) {
            var pin = new google.maps.marker.PinElement({
                background: '#1a73e8', borderColor: '#ffffff', glyphColor: '#ffffff', scale: 0.9
            });
            this.userMarker = new google.maps.marker.AdvancedMarkerElement({
                position: position, map: this.map, content: pin.element, title: 'You are here'
            });
        } else {
            this.userMarker = new google.maps.Marker({
                position: position,
                map: this.map,
                icon: {
                    path: google.maps.SymbolPath.CIRCLE,
                    scale: 7,
                    fillColor: '#1a73e8',
                    fillOpacity: 1,
                    strokeColor: '#ffffff',
                    strokeWeight: 2
                }
            });
        }
    };
    GoogleEngine.prototype.onMarkerClick = function (fn) { this.clickHandler = fn; };
    GoogleEngine.prototype.refresh = function () {
        if (window.google && google.maps) { google.maps.event.trigger(this.map, 'resize'); }
    };

    function LeafletEngine(el, config) {
        this.map = L.map(el).setView([41.9028, 12.4964], config.zoom || 12);
        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
            maxZoom: 19,
            attribution: '&copy; <a href="https://www.openstreetmap.org/copyright">OpenStreetMap</a> contributors'
        }).addTo(this.map);
        this.markers = [];
        this.userMarker = null;
        this.clickHandler = null;
    }
    LeafletEngine.prototype.addMarkers = function (stores) {
        var self = this;
        stores.forEach(function (store) {
            var marker = L.marker([store.lat, store.lng]).addTo(self.map).bindPopup(popupHtml(store));
            marker.on('click', function () {
                if (self.clickHandler) { self.clickHandler(store._index); }
            });
            self.markers[store._index] = marker;
        });
    };
    LeafletEngine.prototype.fit = function () {
        var points = [];
        this.markers.forEach(function (marker) {
            if (marker) { points.push(marker.getLatLng()); }
        });
        if (points.length > 1) {
            this.map.fitBounds(L.latLngBounds(points), { padding: [30, 30] });
        } else if (points.length === 1) {
            this.map.setView(points[0], this.map.getZoom());
        }
    };
    LeafletEngine.prototype.focus = function (index) {
        var marker = this.markers[index];
        if (!marker) { return; }
        this.map.setView(marker.getLatLng(), Math.max(this.map.getZoom(), 14));
        marker.openPopup();
    };
    LeafletEngine.prototype.panTo = function (lat, lng) {
        this.map.panTo([lat, lng]);
    };
    LeafletEngine.prototype.setUserMarker = function (lat, lng) {
        if (this.userMarker) { this.map.removeLayer(this.userMarker); }
        this.userMarker = L.circleMarker([lat, lng], {
            radius: 7, color: '#ffffff', weight: 2, fillColor: '#1a73e8', fillOpacity: 1
        }).addTo(this.map);
    };
    LeafletEngine.prototype.onMarkerClick = function (fn) { this.clickHandler = fn; };
    LeafletEngine.prototype.refresh = function () { this.map.invalidateSize(); };

    window.mageosSlMap = function (el, config) {
        config = config || {};
        return config.provider === 'googlemaps'
            ? new GoogleEngine(el, config)
            : new LeafletEngine(el, config);
    };
})();