<div class="rounded-xl border border-gray-200 dark:border-white/10 overflow-hidden" x-data="zoneMapDrawer()">
    <div class="px-4 py-3 bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between">
        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">🗺️ Gambar Kawasan di Peta</span>
        <div class="flex gap-2">
            <button type="button" x-on:click="$refs.fileInput.click()"
                class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-primary-600 border border-primary-300 rounded-lg hover:bg-primary-50 transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                Import (GeoJSON/KML/SHP Zip)
            </button>
            <input type="file" x-ref="fileInput" class="hidden" accept=".json,.geojson,.kml,.zip" x-on:change="importFile($event)">

            <button type="button" x-on:click="clearDrawing()"
                class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-danger-600 border border-danger-300 rounded-lg hover:bg-danger-50 transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
                Hapus
            </button>
        </div>
    </div>

    <div id="zone-draw-map" style="height: 450px; width: 100%; margin-bottom: 1rem;"></div>

    <div class="px-4 py-2 bg-gray-50 dark:bg-white/5 border-t border-gray-200 dark:border-white/10 text-xs text-gray-500">
        💡 <strong>Cara Gambar:</strong> Klik ikon profil polygon di kiri peta, lalu mulai klik pada peta. Klik titik
        pertama untuk mengakhiri gambar. Atau gunakan tombol <strong>Import</strong> untuk mengunggah file spasial.
    </div>
</div>

@push('scripts')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" crossorigin="" />
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.css" crossorigin="" />
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js" crossorigin=""></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/leaflet.draw/1.0.4/leaflet.draw.js" crossorigin=""></script>
    <script src="https://unpkg.com/@tmcw/togeojson@5.0.0/dist/togeojson.umd.js"></script>
    <script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>

    <script>
        document.addEventListener('alpine:init', () => {
            Alpine.data('zoneMapDrawer', () => ({
                map: null,
                drawnItems: null,
                drawControl: null,

                init() {
                    this.$nextTick(() => {
                        if (this.map) return;

                        this.map = L.map('zone-draw-map').setView([0.5435, 123.0568], 11);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(this.map);

                        this.drawnItems = new L.FeatureGroup().addTo(this.map);

                        // Load existing geojson if editing
                        const hiddenField = document.querySelector('[wire\\:model*="geojson"]');
                        if (hiddenField && hiddenField.value) {
                            try {
                                const geojson = JSON.parse(hiddenField.value);
                                L.geoJSON(geojson, {
                                    onEachFeature: (feature, layer) => {
                                        this.drawnItems.addLayer(layer);
                                    }
                                });
                                // Zoom to area
                                if (this.drawnItems.getLayers().length > 0) {
                                    this.map.fitBounds(this.drawnItems.getBounds());
                                }
                            } catch (e) {}
                        }

                        this.drawControl = new L.Control.Draw({
                            edit: {
                                featureGroup: this.drawnItems
                            },
                            draw: {
                                polygon: {
                                    allowIntersection: false,
                                    shapeOptions: {
                                        color: '#10b981',
                                        fillColor: '#10b981',
                                        fillOpacity: 0.3
                                    }
                                },
                                polyline: false,
                                rectangle: false,
                                circle: false,
                                circlemarker: false,
                                marker: false,
                            }
                        }).addTo(this.map);

                        this.map.on(L.Draw.Event.CREATED, (e) => {
                            this.drawnItems.clearLayers();
                            this.drawnItems.addLayer(e.layer);
                            this.updateHiddenField();
                        });

                        this.map.on(L.Draw.Event.EDITED, () => {
                            this.updateHiddenField();
                        });

                        this.map.on(L.Draw.Event.DELETED, () => {
                            this.updateHiddenField();
                        });

                        setTimeout(() => this.map.invalidateSize(), 300);
                    });
                },

                importFile(event) {
                    const file = event.target.files[0];
                    if (!file) return;

                    const reader = new FileReader();
                    const extension = file.name.split('.').pop().toLowerCase();

                    reader.onload = async (e) => {
                        let geojson = null;

                        try {
                            if (extension === 'json' || extension === 'geojson') {
                                geojson = JSON.parse(e.target.result);
                            } else if (extension === 'kml') {
                                const parser = new DOMParser();
                                const xmlDoc = parser.parseFromString(e.target.result, "text/xml");
                                geojson = toGeoJSON.kml(xmlDoc);
                            } else if (extension === 'zip') {
                                geojson = await shp(e.target.result);
                            }

                            if (geojson) {
                                this.drawnItems.clearLayers();
                                L.geoJSON(geojson, {
                                    onEachFeature: (feature, layer) => {
                                        // Only add polygons or multipolygons
                                        if (layer instanceof L.Polygon || layer instanceof L.MultiPolygon) {
                                            this.drawnItems.addLayer(layer);
                                        }
                                    },
                                    style: {
                                        color: '#10b981',
                                        fillColor: '#10b981',
                                        fillOpacity: 0.3
                                    }
                                });

                                if (this.drawnItems.getLayers().length > 0) {
                                    this.map.fitBounds(this.drawnItems.getBounds());
                                    this.updateHiddenField();
                                } else {
                                    alert("File tidak mengandung data poligon yang valid.");
                                }
                            }
                        } catch (error) {
                            console.error("Import error:", error);
                            alert("Gagal mengimpor file. Pastikan format file benar.");
                        }
                    };

                    if (extension === 'zip') {
                        reader.readAsArrayBuffer(file);
                    } else {
                        reader.readAsText(file);
                    }

                    // Reset input
                    event.target.value = '';
                },

                updateHiddenField() {
                    const hiddenField = document.querySelector('[wire\\:model*="geojson"]');
                    if (hiddenField) {
                        const geojson = this.drawnItems.toGeoJSON();
                        if (geojson.features.length > 0) {
                            hiddenField.value = JSON.stringify(geojson);
                        } else {
                            hiddenField.value = '';
                        }

                        hiddenField.dispatchEvent(new Event('input'));
                        hiddenField.dispatchEvent(new Event('change'));
                    }
                },

                clearDrawing() {
                    if (this.drawnItems) {
                        this.drawnItems.clearLayers();
                        this.updateHiddenField();
                    }
                }
            }));
        });
    </script>
@endpush

