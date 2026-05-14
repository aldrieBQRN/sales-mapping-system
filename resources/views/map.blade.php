<!DOCTYPE html>
<html lang="en" data-bs-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, maximum-scale=1.0, user-scalable=no">
    <title>Sales Mapping | Live View</title>

    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.1/font/bootstrap-icons.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
    <link rel="icon" href="data:,">

    <style>
        :root {
            --color-region: #f97316;
            --color-city: #10b981;
        }

        body, html { margin: 0; padding: 0; height: 100%; width: 100%; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* --- CONTROLS --- */
        .controls-container {
            position: absolute; top: 20px; left: 50%; transform: translateX(-50%);
            z-index: 1000; width: auto; max-width: 90%;
            display: flex; justify-content: center;
            transition: all 0.3s ease;
        }

        .region-controls {
            display: flex; gap: 5px;
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px);
            padding: 6px; border-radius: 50px; border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px -5px rgba(0,0,0,0.1);
        }

        .btn-region {
            background: transparent; border: none; color: #64748b;
            padding: 10px 28px; border-radius: 40px; font-size: 0.9rem; font-weight: 700;
            cursor: pointer; transition: all 0.2s; white-space: nowrap;
            -webkit-tap-highlight-color: transparent;
        }
        .btn-region:hover { color: var(--color-region); background: #fff7ed; }
        .btn-region.active { background: var(--color-region); color: #fff; box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3); }

        @media (max-width: 640px) {
            .controls-container { top: 16px; width: 94%; max-width: 400px; }
            .region-controls { width: 100%; display: grid; grid-template-columns: 1fr 1fr 1fr; padding: 5px; gap: 4px; border-radius: 16px; }
            .btn-region { padding: 10px 0; width: 100%; text-align: center; font-size: 0.85rem; border-radius: 12px; }
        }

        /* --- LEGEND CONTAINER (DESKTOP DEFAULT) --- */
        .legend-container { position: absolute; bottom: 30px; right: 20px; z-index: 2000; display: flex; flex-direction: column; align-items: flex-end; gap: 10px; }

        .map-legend {
            background: rgba(255, 255, 255, 0.98); backdrop-filter: blur(12px);
            padding: 20px; border-radius: 20px; border: 1px solid #e2e8f0;
            box-shadow: 0 10px 40px -10px rgba(0,0,0,0.15); min-width: 220px;
            display: block; /* Visible by default on Desktop */
            transform-origin: bottom right; animation: fadeUp 0.2s ease-out;
        }

        @keyframes fadeUp { from { opacity: 0; transform: scale(0.95); } to { opacity: 1; transform: scale(1); } }

        .legend-section-title { font-size: 0.65rem; font-weight: 800; text-transform: uppercase; letter-spacing: 0.05em; color: #94a3b8; margin-bottom: 10px; display: block; }
        .legend-item { display: flex; align-items: center; gap: 12px; margin-bottom: 12px; }
        .legend-item:last-child { margin-bottom: 0; }
        .legend-icon { width: 10px; height: 10px; border-radius: 50%; flex-shrink: 0; }

        .icon-region { width: 16px; height: 16px; background: var(--color-region); border: 2px solid #fff; box-shadow: 0 0 0 1px #fed7aa; }
        .icon-city { width: 14px; height: 14px; background: var(--color-city); border: 2px solid #fff; box-shadow: 0 0 0 1px #a7f3d0; }

        .legend-label { font-size: 0.85rem; font-weight: 600; color: #334155; flex-grow: 1; }
        .legend-count { font-size: 0.75rem; font-weight: 700; color: #475569; background: #f1f5f9; padding: 2px 8px; border-radius: 6px; min-width: 30px; text-align: center; }
        .legend-divider { height: 1px; background: #e2e8f0; margin: 12px 0; }
        .total-row { display: flex; align-items: center; justify-content: space-between; margin-top: 4px; }
        .total-label { font-size: 0.8rem; font-weight: 700; color: #0f172a; }
        .total-badge { background: #0f172a; color: white; padding: 4px 10px; border-radius: 8px; font-weight: 700; font-size: 0.75rem; }

        .btn-toggle-legend {
            width: 48px; height: 48px; border-radius: 50%; border: none;
            background: white; color: #0f172a; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            font-size: 1.25rem; align-items: center; justify-content: center;
            cursor: pointer; transition: transform 0.2s;
            display: none; /* Hidden by default on Desktop */
        }
        .btn-toggle-legend:hover { transform: scale(1.05); background: #f8fafc; }

        /* --- MOBILE OVERRIDES --- */
        @media (max-width: 768px) {
            .map-legend {
                display: none; /* Hide legend on mobile */
                position: absolute; bottom: 80px; right: 20px;
            }
            .map-legend.show { display: block; } /* Allow toggle */

            .btn-toggle-legend {
                display: flex; /* Show button on mobile */
            }

            .leaflet-bottom.leaflet-left { bottom: 20px; left: 10px; }
        }

        /* --- MARKERS --- */
        .marker-region {
            width: 30px; height: 30px; border-radius: 50%; border: 3px solid #fff;
            background-color: var(--color-region);
            box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4);
            animation: pulse-orange 2s infinite; cursor: pointer;
        }
        .marker-city {
            width: 20px; height: 20px; border-radius: 50%; border: 3px solid #fff;
            background-color: var(--color-city);
            box-shadow: 0 4px 12px rgba(16, 185, 129, 0.4);
            display: flex; align-items: center; justify-content: center;
            transition: transform 0.2s; cursor: pointer;
        }
        .marker-city:hover { transform: scale(1.3); z-index: 1000 !important; }

        .marker-dot {
            width: 14px; height: 14px; border-radius: 50%;
            border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.2);
            transition: transform 0.2s;
        }
        .marker-dot:hover { transform: scale(1.3); }

        @keyframes pulse-orange {
            0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.4); }
            70% { box-shadow: 0 0 0 12px rgba(249, 115, 22, 0); }
            100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); }
        }

        /* --- TOOLTIPS --- */
        .leaflet-tooltip.custom-tooltip { background: transparent; border: none; box-shadow: none; padding: 0; }
        .leaflet-tooltip-top:before, .leaflet-tooltip-bottom:before, .leaflet-tooltip-left:before, .leaflet-tooltip-right:before { display: none; }
        .tooltip-card-content { background: white; border-radius: 12px; padding: 14px; box-shadow: 0 10px 30px rgba(0,0,0,0.15); text-align: left; min-width: 200px; }
        .popup-badge { font-size: 0.6rem; padding: 3px 8px; border-radius: 50px; font-weight: 700; text-transform: uppercase; color: #fff; display: inline-block; margin-bottom: 6px; }
        .popup-title { font-weight: 700; font-size: 0.95rem; color: #0f172a; line-height: 1.2; margin-bottom: 2px; }
        .popup-city { font-size: 0.8rem; color: #64748b; margin-top: 4px; }

        .region-tooltip {
            background: rgba(255, 255, 255, 0.95); border: 1px solid #e2e8f0; border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1); font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.8rem; padding: 6px 10px; text-align: center; font-weight: 600;
        }

        #map { width: 100%; height: 100%; background: #e5e7eb; z-index: 1; }
    </style>
</head>
<body>

    <div class="controls-container">
        <div class="region-controls" id="topControls">
            <button class="btn-region" onclick="flyToZone('luzon', this)">Luzon</button>
            <button class="btn-region" onclick="flyToZone('visayas', this)">Visayas</button>
            <button class="btn-region" onclick="flyToZone('mindanao', this)">Mindanao</button>
        </div>
    </div>

    <div class="legend-container" id="legendContainer">
        <div class="map-legend" id="legendBox">
            <span class="legend-section-title">Map Layers</span>
            <div class="legend-item">
                <div class="legend-icon icon-region"></div>
                <div class="legend-label">Region Center</div>
            </div>
            <div class="legend-item">
                <div class="legend-icon icon-city"></div>
                <div class="legend-label">Municipality</div>
            </div>

            <div class="legend-divider"></div>

            <span class="legend-section-title">Statistics</span>

            @if(isset($clientTypes) && $clientTypes->count() > 0)
                @foreach($clientTypes as $type)
                <div class="legend-item">
                    <div class="legend-icon" style="background-color: {{ $type->color_code }}; border: 2px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.2);"></div>
                    <div class="legend-label">{{ $type->name }}</div>
                    <div class="legend-count" id="count-{{ Str::slug($type->name) }}">0</div>
                </div>
                @endforeach
            @else
                <div class="legend-item"><div class="legend-label text-xs text-slate-400">No Types Defined</div></div>
            @endif

            <div class="total-row pt-2 mt-2 border-t border-slate-100">
                <div class="total-label">Total Clients</div>
                <div class="total-badge" id="countTotal">0</div>
            </div>
        </div>
        <button class="btn-toggle-legend" onclick="document.getElementById('legendBox').classList.toggle('show')">
            <i class="bi bi-layers-half"></i>
        </button>
    </div>

    <div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let masterData = [];
    let regionMarkers = {};
    let cityMarkers = {};
    let clientLayers = {};
    let currentLevel = 'national';
    let activeRegion = null;
    let activeCity = null;
    let isAnimating = false;

    // Passing dynamic types from Laravel to JS to parse counts
    const availableTypes = @json($clientTypes ?? []);

    const REGION_CENTERS = {
        'National Capital Region (NCR)': [14.6091, 121.0223],
        'Cordillera Administrative Region (CAR)': [16.4023, 120.5960],
        'Region I (Ilocos Region)': [16.6160, 120.3160],
        'Region II (Cagayan Valley)': [17.6132, 121.7270],
        'Region III (Central Luzon)': [15.4828, 120.7120],
        'Region IV-A (CALABARZON)': [14.1008, 121.0794],
        'Region IV-B (MIMAROPA)': [9.7392, 118.7833],
        'Region V (Bicol Region)': [13.1391, 123.7438],
        'Region VI (Western Visayas)': [10.7202, 122.5621],
        'Region VII (Central Visayas)': [10.3157, 123.8854],
        'Region VIII (Eastern Visayas)': [11.2433, 125.0047],
        'Region IX (Zamboanga Peninsula)': [6.9214, 122.0790],
        'Region X (Northern Mindanao)': [8.4542, 124.6319],
        'Region XI (Davao Region)': [7.1907, 125.4553],
        'Region XII (SOCCSKSARGEN)': [6.5048, 124.8425],
        'Region XIII (Caraga)': [8.9475, 125.5406],
        'Bangsamoro Autonomous Region in Muslim Mindanao (BARMM)': [7.2192, 124.2416]
    };

    document.addEventListener("DOMContentLoaded", () => {
        initMap();
        loadData();
        setInterval(loadData, 5000);
    });

    function initMap() {
        map = L.map('map', { zoomControl: false }).setView([12.8797, 121.7740], 6);
        L.control.zoom({ position: 'bottomleft' }).addTo(map);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', { attribution: '&copy; CARTO', maxZoom: 20 }).addTo(map);

        map.on('zoomend', () => {
            if (isAnimating) return;
            let zoom = map.getZoom();
            if (currentLevel === 'city' && zoom < 11) {
                renderRegional(activeRegion);
            } else if (currentLevel === 'regional' && zoom < 8) {
                renderNational();
            }
        });

        map.on('moveend', () => { isAnimating = false; });

        map.on('click', () => {
            if (window.innerWidth < 768) map.closePopup();
        });
    }

    function loadData() {
        fetch("{{ route('api.locations') }}")
            .then(r => r.json())
            .then(data => {
                if (data.length !== masterData.length) {
                    masterData = data;
                    updateCounts(masterData);
                    buildLayers();
                    if(currentLevel === 'national') renderNational();
                    else restoreView();
                }
            })
            .catch(err => console.error("Error loading data:", err));
    }

    function updateCounts(data) {
        document.getElementById('countTotal').innerText = data.length;

        // DYNAMIC COUNTS update
        availableTypes.forEach(type => {
            let slug = type.name.toLowerCase().replace(/[^a-z0-9]+/g, '-').replace(/(^-|-$)+/g, '');
            let countId = 'count-' + slug;
            let el = document.getElementById(countId);
            if(el) {
                el.innerText = data.filter(c => (c.type || c.client_type) === type.name).length;
            }
        });
    }

    function buildLayers() {
        Object.values(regionMarkers).forEach(l => map.removeLayer(l));
        Object.values(cityMarkers).forEach(l => map.removeLayer(l));
        Object.values(clientLayers).forEach(l => map.removeLayer(l));
        regionMarkers = {}; cityMarkers = {}; clientLayers = {};

        let hierarchy = {};
        masterData.forEach(c => {
            let r = c.region || 'Unknown';
            let city = c.city || 'Unknown';
            if (!hierarchy[r]) hierarchy[r] = {};
            if (!hierarchy[r][city]) hierarchy[r][city] = { clients: [], latSum: 0, lngSum: 0, count: 0 };

            hierarchy[r][city].clients.push(c);
            hierarchy[r][city].latSum += parseFloat(c.coords[0]);
            hierarchy[r][city].lngSum += parseFloat(c.coords[1]);
            hierarchy[r][city].count++;
        });

        for (let rName in hierarchy) {
            if (REGION_CENTERS[rName]) {
                let rMarker = L.marker(REGION_CENTERS[rName], {
                    icon: L.divIcon({ className: 'custom-region-icon', html: `<div class="marker-region"></div>`, iconSize: [30, 30], iconAnchor: [15, 15] }),
                    zIndexOffset: 1000
                }).bindTooltip(`${rName}`, { direction: 'top', className: 'region-tooltip', offset: [0, -10] });

                rMarker.on('click', () => { activeRegion = rName; flyToRegion(rName); });
                rMarker.on('contextmenu', function(e) { this.openTooltip(); });
                regionMarkers[rName] = rMarker;
            }

            for (let cName in hierarchy[rName]) {
                let cityData = hierarchy[rName][cName];
                let avgLat = cityData.latSum / cityData.count;
                let avgLng = cityData.lngSum / cityData.count;
                let cityCenter = [avgLat, avgLng];

                let cityMarker = L.marker(cityCenter, {
                    icon: L.divIcon({ className: 'custom-city-icon', html: `<div class="marker-city"></div>`, iconSize: [20, 20], iconAnchor: [10, 10] }),
                    zIndexOffset: 500
                }).bindTooltip(`${cName}<br><small>${cityData.count} Clients</small>`, { direction: 'top', className: 'region-tooltip', offset: [0, -10] });

                cityMarker.on('click', () => { activeCity = cName; flyToCity(rName, cName, cityCenter); });
                cityMarker.on('contextmenu', function(e) { this.openTooltip(); });
                cityMarkers[`${rName}-${cName}`] = cityMarker;

                let clientsGroup = L.layerGroup();
                cityData.clients.forEach(c => {
                    let typeName = c.type || c.client_type || 'Unknown';
                    // Extract color passed from the API meta structure
                    let pinColor = (c.meta && c.meta.color) ? c.meta.color : '#94a3b8';

                    // Inject Dynamic Background Color
                    let dIcon = L.divIcon({
                        className: 'custom-pin',
                        html: `<div class="marker-dot" style="background-color: ${pinColor}; border: 2px solid #fff;"></div>`,
                        iconSize: [14, 14], iconAnchor: [7, 7]
                    });

                    let m = L.marker([parseFloat(c.coords[0]), parseFloat(c.coords[1])], { icon: dIcon });

                    // Inject Dynamic Badge Color
                    let content = `
                        <div class="tooltip-card-content">
                            <span class="popup-badge" style="background-color: ${pinColor}; color: #fff;">${typeName}</span>
                            <div class="popup-title">${c.name}</div>
                            <div class="popup-city">
                                <i class="bi bi-geo-alt"></i> ${c.city}
                                <div style="font-size: 0.75rem; color: #94a3b8; margin-top: 4px; padding-top: 4px; border-top: 1px solid #f1f5f9;">${c.region}</div>
                            </div>
                        </div>`;

                    m.bindTooltip(content, { direction: 'top', className: 'custom-tooltip', offset: [0, -10], opacity: 1 });
                    m.on('click', function(e) { map.panTo(e.latlng); });
                    m.on('contextmenu', function(e) { this.openTooltip(); });

                    clientsGroup.addLayer(m);
                });
                clientLayers[`${rName}-${cName}`] = clientsGroup;
            }
        }
        renderNational();
    }

    // --- RENDER LOGIC ---
    function renderNational() {
        currentLevel = 'national';
        activeRegion = null; activeCity = null;
        document.querySelectorAll('.btn-region').forEach(b => b.classList.remove('active'));

        Object.values(regionMarkers).forEach(l => { if(!map.hasLayer(l)) map.addLayer(l); });
        Object.values(cityMarkers).forEach(l => map.removeLayer(l));
        Object.values(clientLayers).forEach(l => map.removeLayer(l));
    }

    function renderRegional(rName) {
        if (!rName) return;
        currentLevel = 'regional';
        activeRegion = rName; activeCity = null;

        Object.keys(regionMarkers).forEach(key => {
            if (key === rName) { if (map.hasLayer(regionMarkers[key])) map.removeLayer(regionMarkers[key]); }
            else { if (!map.hasLayer(regionMarkers[key])) map.addLayer(regionMarkers[key]); }
        });

        Object.keys(cityMarkers).forEach(key => {
            if (key.startsWith(rName + '-')) { if (!map.hasLayer(cityMarkers[key])) map.addLayer(cityMarkers[key]); }
            else { if (map.hasLayer(cityMarkers[key])) map.removeLayer(cityMarkers[key]); }
        });

        Object.values(clientLayers).forEach(l => map.removeLayer(l));
    }

    function renderCity(rName, cName) {
        currentLevel = 'city';
        activeCity = cName;

        Object.keys(regionMarkers).forEach(key => {
            if (key === rName) { if (map.hasLayer(regionMarkers[key])) map.removeLayer(regionMarkers[key]); }
            else { if (!map.hasLayer(regionMarkers[key])) map.addLayer(regionMarkers[key]); }
        });

        Object.keys(cityMarkers).forEach(key => {
            if (key === `${rName}-${cName}`) { if (map.hasLayer(cityMarkers[key])) map.removeLayer(cityMarkers[key]); }
            else if (key.startsWith(rName + '-')) { if (!map.hasLayer(cityMarkers[key])) map.addLayer(cityMarkers[key]); }
            else { if (map.hasLayer(cityMarkers[key])) map.removeLayer(cityMarkers[key]); }
        });

        Object.values(clientLayers).forEach(l => map.removeLayer(l));
        let key = `${rName}-${cName}`;
        if (clientLayers[key]) map.addLayer(clientLayers[key]);
    }

    function flyToRegion(rName) {
        isAnimating = true; renderRegional(rName);
        if (REGION_CENTERS[rName]) map.flyTo(REGION_CENTERS[rName], 9, { duration: 1.2 });
        else isAnimating = false;
    }

    function flyToCity(rName, cName, center) {
        isAnimating = true; renderCity(rName, cName);
        map.flyTo(center, 11, { duration: 1.0 });
    }

    function restoreView() {
        if (currentLevel === 'national') renderNational();
        else if (currentLevel === 'regional') renderRegional(activeRegion);
        else if (currentLevel === 'city') renderCity(activeRegion, activeCity);
    }

    function flyToZone(zone, btn) {
        const zones = {
            'luzon': { lat: 15.0, lng: 121.0, zoom: 7 },
            'visayas': { lat: 10.5, lng: 123.5, zoom: 8 },
            'mindanao': { lat: 7.5, lng: 124.5, zoom: 7 }
        };
        const loc = zones[zone];
        if(loc) {
            isAnimating = true;
            renderNational();
            document.querySelectorAll('.btn-region').forEach(b => b.classList.remove('active'));
            if(btn) btn.classList.add('active');
            setTimeout(() => map.flyTo([loc.lat, loc.lng], loc.zoom, { duration: 1.2 }), 100);
        }
    }
</script>
</body>
</html>