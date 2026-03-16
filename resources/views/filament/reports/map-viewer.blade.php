<div class="rounded-xl border border-gray-200 dark:border-white/10 overflow-hidden" x-data="reportMapViewer()">
    <div id="report-view-map" style="height: 400px; width: 100%; z-index: 10;" wire:ignore></div>
</div>

<script>
    document.addEventListener('alpine:init', () => {
        if (Alpine.data('reportMapViewer')) return;

        Alpine.data('reportMapViewer', () => ({
            map: null,
            init() {
                this.$nextTick(() => {
                    const lat = {{ $getRecord()->latitude }};
                    const lng = {{ $getRecord()->longitude }};

                    if (!lat || !lng) return;
                    if (this.map) return;

                    // Ensure Leaflet is loaded. Since it's in welcome.blade.php, 
                    // we check for L. In Filament panel, we might need to load it.
                    const setup = () => {
                        this.map = L.map('report-view-map').setView([lat, lng], 15);

                        L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                            maxZoom: 19,
                            attribution: '© OpenStreetMap'
                        }).addTo(this.map);

                        L.marker([lat, lng]).addTo(this.map);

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
