<div class="rounded-xl border border-gray-200 dark:border-white/10 overflow-hidden" x-data="locationPicker()">
    <div id="location-picker-map" style="height: 400px; width: 100%; z-index: 10;" wire:ignore></div>
    <div class="px-4 py-2 bg-gray-50 dark:bg-white/5 border-t border-gray-200 dark:border-white/10 text-xs text-gray-500">
        💡 <strong>Cara Memilih Lokasi:</strong> Klik pada titik di peta untuk menentukan koordinat latitude dan longitude secara otomatis.
    </div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        if (Alpine.data('locationPicker')) return;

        Alpine.data('locationPicker', () => ({
            map: null,
            marker: null,

            init() {
                this.$nextTick(() => {
                    if (this.map) return;

                    const setup = () => {
                        const latInput = document.querySelector('[wire\\:model*="latitude"]');
                        const lngInput = document.querySelector('[wire\\:model*="longitude"]');

                        let initialLat = latInput ? parseFloat(latInput.value) : -3.750;
                        let initialLng = lngInput ? parseFloat(lngInput.value) : 103.760;

                        // Default if NaN
                        if (isNaN(initialLat)) initialLat = -3.750;
                        if (isNaN(initialLng)) initialLng = 103.760;

                        this.map = L.map('location-picker-map').setView([initialLat, initialLng], 12);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(this.map);

                        // If we have initial values from the inputs, show marker
                        if (latInput && latInput.value && lngInput && lngInput.value) {
                             this.marker = L.marker([initialLat, initialLng]).addTo(this.map);
                             this.map.setView([initialLat, initialLng], 14);
                        }

                        this.map.on('click', (e) => {
                            const { lat, lng } = e.latlng;
                            
                            if (this.marker) {
                                this.marker.setLatLng(e.latlng);
                            } else {
                                this.marker = L.marker(e.latlng).addTo(this.map);
                            }

                            // Update Filament inputs
                            const latIn = document.querySelector('[wire\\:model*="latitude"]');
                            const lngIn = document.querySelector('[wire\\:model*="longitude"]');

                            if (latIn) {
                                latIn.value = lat.toFixed(7);
                                latIn.dispatchEvent(new Event('input'));
                            }
                            if (lngIn) {
                                lngIn.value = lng.toFixed(7);
                                lngIn.dispatchEvent(new Event('input'));
                            }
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
            }
        }));
    });
</script>
