<div class="rounded-xl border border-gray-200 dark:border-white/10 overflow-hidden" 
    x-data="locationPicker()"
    x-on:change.window="if($event.target.dataset.lat || $event.target.dataset.lng) updateFromInputs()"
    x-on:input.window="if($event.target.dataset.lat || $event.target.dataset.lng) updateFromInputs()">
    <div class="px-4 py-3 bg-gray-50 dark:bg-white/5 border-b border-gray-200 dark:border-white/10 flex items-center justify-between">
        <span class="text-sm font-semibold text-gray-700 dark:text-gray-300">📍 Pilih Titik Lokasi</span>
        <div class="flex gap-2">
            <button type="button" x-on:click="$refs.fileInput.click()"
                class="inline-flex items-center gap-1 px-2 py-1 text-xs font-medium text-primary-600 border border-primary-300 rounded-lg hover:bg-primary-50 transition">
                <svg class="w-3 h-3" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M4 16v1a3 3 0 003 3h10a3 3 0 003-3v-1m-4-8l-4-4m0 0L8 8m4-4v12" />
                </svg>
                Import Lokasi
            </button>
            <input type="file" x-ref="fileInput" class="hidden" accept=".json,.geojson,.kml,.zip" x-on:change="importFile($event)">
        </div>
    </div>

    <div id="location-picker-map" style="height: 400px; width: 100%; z-index: 10;" wire:ignore></div>
    
    <div class="px-4 py-2 bg-gray-50 dark:bg-white/5 border-t border-gray-200 dark:border-white/10 text-xs text-gray-500">
        💡 <strong>Cara Memilih Lokasi:</strong> Klik pada titik di peta atau gunakan tombol <strong>Import Lokasi</strong> untuk mengambil koordinat dari file.
    </div>
</div>

<script src="https://unpkg.com/@tmcw/togeojson@5.0.0/dist/togeojson.umd.js"></script>
<script src="https://unpkg.com/shpjs@latest/dist/shp.js"></script>

<script>
    document.addEventListener('alpine:init', () => {
        if (Alpine.data('locationPicker')) return;

        Alpine.data('locationPicker', () => ({
            map: null,
            marker: null,

            updateFromInputs() {
                const latInput = document.querySelector('[data-lat="true"]');
                const lngInput = document.querySelector('[data-lng="true"]');
                if (!latInput || !lngInput) return;

                const lat = parseFloat(latInput.value);
                const lng = parseFloat(lngInput.value);

                if (!isNaN(lat) && !isNaN(lng)) {
                    const latlng = L.latLng(lat, lng);
                    if (this.marker) {
                        this.marker.setLatLng(latlng);
                    } else {
                        this.marker = L.marker(latlng).addTo(this.map);
                    }
                    this.map.setView(latlng, this.map.getZoom());
                }
            },

            init() {
                this.$nextTick(() => {
                    if (this.map) return;

                    const setup = () => {
                        const latInput = document.querySelector('[data-lat="true"]');
                        const lngInput = document.querySelector('[data-lng="true"]');

                        let initialLat = latInput ? parseFloat(latInput.value) : 0.5435;
                        let initialLng = lngInput ? parseFloat(lngInput.value) : 123.0568;

                        if (isNaN(initialLat)) initialLat = 0.5435;
                        if (isNaN(initialLng)) initialLng = 123.0568;

                        this.map = L.map('location-picker-map').setView([initialLat, initialLng], 12);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(this.map);

                        if (latInput && latInput.value && lngInput && lngInput.value) {
                             this.marker = L.marker([initialLat, initialLng]).addTo(this.map);
                             this.map.setView([initialLat, initialLng], 14);
                        }

                        this.map.on('click', (e) => {
                            this.setPoint(e.latlng);
                        });

                        setTimeout(() => {
                            this.map.invalidateSize();
                        }, 500);
                    };

                    if (typeof L === 'undefined') {
                        const link = document.createElement('link');
                        link.rel = 'stylesheet';
                        link.href = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.css';
                        document.head.appendChild(link);

                        const script = document.createElement('script');
                        script.src = 'https://unpkg.com/leaflet@1.9.4/dist/leaflet.js';
                        script.onload = setup;
                        document.head.appendChild(script);
                    } else {
                        setup();
                    }
                });
            },

            setPoint(latlng) {
                if (this.marker) {
                    this.marker.setLatLng(latlng);
                } else {
                    this.marker = L.marker(latlng).addTo(this.map);
                }

                this.map.setView(latlng, this.map.getZoom());

                const latIn = document.querySelector('[data-lat="true"]');
                const lngIn = document.querySelector('[data-lng="true"]');

                if (latIn) {
                    latIn.value = latlng.lat.toFixed(7);
                    latIn.dispatchEvent(new Event('input'));
                }
                if (lngIn) {
                    lngIn.value = latlng.lng.toFixed(7);
                    lngIn.dispatchEvent(new Event('input'));
                }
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
                            let point = null;
                            
                            // Handle both FeatureCollection and single Feature/Geometry
                            const features = geojson.features || (geojson.type === 'Feature' ? [geojson] : []);
                            
                            if (features.length > 0) {
                                for (const feature of features) {
                                    if (feature.geometry && feature.geometry.type === 'Point') {
                                        point = L.latLng(feature.geometry.coordinates[1], feature.geometry.coordinates[0]);
                                        break;
                                    }
                                }
                            } else if (geojson.type === 'Point') {
                                point = L.latLng(geojson.coordinates[1], geojson.coordinates[0]);
                            }

                            if (point) {
                                this.setPoint(point);
                                this.map.setView(point, 16);
                            } else {
                                alert("File tidak mengandung data titik (Point) yang valid.");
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

                event.target.value = '';
            }
        }));
    });
</script>

