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
            --color-deped: #dc2626;
            --color-govt: #2563eb;
        }

        body, html { margin: 0; padding: 0; height: 100%; width: 100%; overflow: hidden; font-family: 'Plus Jakarta Sans', sans-serif; }

        /* --- 1. RESPONSIVE CONTROLS --- */
        .controls-container {
            position: absolute;
            top: 20px;
            left: 50%;
            transform: translateX(-50%);
            z-index: 1000;
            width: auto;
            max-width: 95%;
            display: flex;
            justify-content: center;
        }

        .region-controls {
            display: flex; gap: 8px;
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px);
            padding: 6px 8px; border-radius: 50px; border: 1px solid #e2e8f0;
            box-shadow: 0 4px 15px rgba(0,0,0,0.08);
            overflow-x: auto; white-space: nowrap;
            scrollbar-width: none;
        }
        .region-controls::-webkit-scrollbar { display: none; }

        .btn-region {
            background: transparent; border: none; color: #64748b;
            padding: 8px 20px; border-radius: 40px; font-size: 0.85rem; font-weight: 700;
            cursor: pointer; transition: all 0.2s; white-space: nowrap;
        }
        .btn-region:hover, .btn-region:active, .btn-region.active {
            background: var(--color-region);
            color: #fff;
            box-shadow: 0 4px 12px rgba(249, 115, 22, 0.3);
        }

        /* --- 2. LEGEND --- */
        .legend-container {
            position: absolute; bottom: 30px; right: 20px; z-index: 2000;
            display: flex; flex-direction: column; align-items: flex-end; gap: 10px;
        }
        .map-legend {
            background: rgba(255, 255, 255, 0.95); backdrop-filter: blur(12px);
            padding: 16px; border-radius: 16px; border: 1px solid #e2e8f0;
            box-shadow: 0 10px 25px rgba(0,0,0,0.1);
            min-width: 190px;
            transition: transform 0.3s ease, opacity 0.3s ease;
            transform-origin: bottom right;
        }
        .btn-toggle-legend {
            display: none;
            width: 44px; height: 44px; border-radius: 50%; border: none;
            background: white; color: #0f172a; box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            font-size: 1.2rem; align-items: center; justify-content: center;
            cursor: pointer; z-index: 2001;
        }

        /* Legend Styling */
        .legend-item { display: flex; align-items: center; gap: 10px; margin-bottom: 8px; }
        .legend-icon { width: 12px; height: 12px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 2px 5px rgba(0,0,0,0.2); }
        .icon-deped { background-color: var(--color-deped); }
        .icon-govt { background-color: var(--color-govt); }
        .icon-region { width: 18px; height: 18px; background-color: var(--color-region); border: 2px solid #fff; }
        .legend-label { font-size: 0.8rem; font-weight: 600; color: #0f172a; flex-grow: 1; }
        .legend-count { font-size: 0.7rem; font-weight: 700; color: #64748b; background: #f1f5f9; padding: 2px 8px; border-radius: 8px; min-width: 30px; text-align: center; }

        /* Total Row Styling */
        .legend-total-row {
            border-top: 1px solid #e2e8f0;
            margin-top: 8px;
            padding-top: 8px;
            margin-bottom: 0;
        }
        .legend-total-row .legend-label { font-weight: 800; color: #0f172a; }
        .legend-total-row .legend-count { background: #0f172a; color: #fff; }

        /* --- MAP ELEMENTS --- */
        .marker-region { width: 30px; height: 30px; border-radius: 50%; border: 3px solid #fff; background-color: var(--color-region); box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4); animation: pulse-orange 2s infinite; cursor: pointer; }
        .marker-dot { width: 14px; height: 14px; border-radius: 50%; border: 2px solid #fff; box-shadow: 0 3px 6px rgba(0,0,0,0.2); transition: transform 0.2s; }
        .marker-dot:hover { transform: scale(1.3); }
        .bg-deped { background-color: var(--color-deped); }
        .bg-govt { background-color: var(--color-govt); }

        @keyframes pulse-orange {
            0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.4); }
            70% { box-shadow: 0 0 0 12px rgba(249, 115, 22, 0); }
            100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); }
        }

        /* --- POPUPS & TOOLTIPS --- */
        .leaflet-popup-content-wrapper { border-radius: 12px; padding: 0; border: none; box-shadow: 0 10px 30px rgba(0,0,0,0.15); pointer-events: none; }
        .leaflet-popup-content { margin: 0; width: 200px !important; }
        .popup-card { padding: 14px; }
        .popup-badge { font-size: 0.6rem; padding: 3px 8px; border-radius: 50px; font-weight: 700; text-transform: uppercase; color: #fff; display: inline-block; margin-bottom: 6px; }
        .bg-danger { background-color: var(--color-deped) !important; }
        .bg-primary { background-color: var(--color-govt) !important; }
        .popup-title { font-weight: 700; font-size: 0.95rem; color: #0f172a; margin-bottom: 2px; line-height: 1.2; }
        .popup-city { font-size: 0.8rem; color: #64748b; display: flex; align-items: center; gap: 4px; margin-top: 4px; }
        .popup-region { font-size: 0.65rem; color: #94a3b8; margin-top: 8px; padding-top: 6px; border-top: 1px solid #f1f5f9; text-transform: uppercase; font-weight: 600; }

        /* Region Tooltip Style */
        .region-tooltip {
            background: rgba(255, 255, 255, 0.95);
            border: 1px solid #e2e8f0;
            border-radius: 8px;
            box-shadow: 0 4px 15px rgba(0,0,0,0.1);
            font-family: 'Plus Jakarta Sans', sans-serif;
            font-size: 0.8rem;
            padding: 8px 12px;
            text-align: center;
        }
        .leaflet-tooltip-top:before { border-top-color: rgba(255,255,255,0.95); }

        #map { width: 100%; height: 100%; background: #e5e7eb; z-index: 1; }

        @media (max-width: 768px) {
            .controls-container { top: 20px; width: 100%; padding: 0 15px; }
            .region-controls { width: 100%; justify-content: space-between; }
            .btn-region { padding: 10px 0; font-size: 0.85rem; flex-grow: 1; text-align: center; }
            .btn-toggle-legend { display: flex; }
            .map-legend { display: none; position: absolute; bottom: 80px; right: 0; }
            .map-legend.show { display: block; animation: fadeUp 0.2s ease; }
            @keyframes fadeUp { from { opacity: 0; transform: translateY(10px); } to { opacity: 1; transform: translateY(0); } }
            .leaflet-bottom.leaflet-left { bottom: 20px; left: 10px; }
        }
    </style>
</head>
<body>

    <div class="controls-container">
        <div class="region-controls" id="topControls">
            <button class="btn-region active" onclick="flyToRegion('luzon')">Luzon</button>
            <button class="btn-region" onclick="flyToRegion('visayas')">Visayas</button>
            <button class="btn-region" onclick="flyToRegion('mindanao')">Mindanao</button>
        </div>
    </div>

    <div class="legend-container" id="legendContainer">
        <div class="map-legend" id="legendBox">
            <div class="legend-item mb-2 pb-2 border-bottom">
                <div class="legend-icon icon-region"></div>
                <div class="legend-label text-muted small">Region Center</div>
            </div>

            <div class="legend-item">
                <div class="legend-icon icon-deped"></div>
                <div class="legend-label">DepEd</div>
                <div class="legend-count" id="countDeped">0</div>
            </div>
            <div class="legend-item">
                <div class="legend-icon icon-govt"></div>
                <div class="legend-label">Government</div>
                <div class="legend-count" id="countGovt">0</div>
            </div>

            <div class="legend-item legend-total-row">
                <div class="legend-icon" style="background:transparent; border:none; width:0;"></div>
                <div class="legend-label">Total Clients</div>
                <div class="legend-count" id="countTotal">0</div>
            </div>
        </div>

        <button class="btn-toggle-legend" onclick="toggleLegend()">
            <i class="bi bi-layers-half"></i>
        </button>
    </div>

    <div id="map"></div>

<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let masterData = [];
    let regionMarkers = {};
    let clientLayers = {};

    // --- STATE TRACKING (For Live Updates) ---
    let currentActiveRegion = null;
    let isDataLoading = false;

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
        startLiveUpdates();
    });

    function initMap() {
        map = L.map('map', { zoomControl: false }).setView([12.8797, 121.7740], 6);
        L.control.zoom({ position: 'bottomleft' }).addTo(map);

        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', {
            attribution: '&copy; CARTO',
            maxZoom: 20
        }).addTo(map);

        const legendContainer = document.getElementById('legendContainer');
        const topControls = document.getElementById('topControls');
        if (legendContainer) {
            L.DomEvent.disableClickPropagation(legendContainer);
            L.DomEvent.disableScrollPropagation(legendContainer);
        }
        if (topControls) {
            L.DomEvent.disableClickPropagation(topControls);
        }

        map.on('zoomend', () => {
            if (map.getZoom() < 8 && currentActiveRegion !== null) {
                resetToRegionalView();
            }
        });

        map.on('click', () => {
            document.getElementById('legendBox').classList.remove('show');
        });
    }

    function toggleLegend() {
        document.getElementById('legendBox').classList.toggle('show');
    }

    function startLiveUpdates() {
        loadData();
        setInterval(loadData, 5000);
    }

    function loadData() {
        if(isDataLoading) return;
        isDataLoading = true;

        fetch("{{ route('api.locations') }}")
            .then(r => r.json())
            .then(data => {
                const hasChanged = JSON.stringify(data) !== JSON.stringify(masterData);
                if (hasChanged || masterData.length === 0) {
                    masterData = data;
                    updateCounts(masterData);
                    refreshMapLayers();
                }
            })
            .catch(err => console.error("Error loading data:", err))
            .finally(() => {
                isDataLoading = false;
            });
    }

    function refreshMapLayers() {
        Object.values(regionMarkers).forEach(layer => { if(map.hasLayer(layer)) map.removeLayer(layer); });
        Object.values(clientLayers).forEach(layer => { if(map.hasLayer(layer)) map.removeLayer(layer); });

        regionMarkers = {};
        clientLayers = {};

        buildLayers();

        if (currentActiveRegion) {
            if (clientLayers[currentActiveRegion] && !map.hasLayer(clientLayers[currentActiveRegion])) {
                map.addLayer(clientLayers[currentActiveRegion]);
            }
        } else {
            Object.values(regionMarkers).forEach(marker => {
                if (!map.hasLayer(marker)) map.addLayer(marker);
            });
        }
    }

    function updateCounts(data) {
        document.getElementById('countTotal').innerText = data.length;
        document.getElementById('countDeped').innerText = data.filter(c => c.type === 'DepEd').length;
        document.getElementById('countGovt').innerText = data.filter(c => c.type === 'Government').length;
    }

    function buildLayers() {
        const grouped = {};
        masterData.forEach(c => { if (!grouped[c.region]) grouped[c.region] = []; grouped[c.region].push(c); });

        Object.keys(grouped).forEach(regionName => {
            const clients = grouped[regionName];
            const center = REGION_CENTERS[regionName];
            const clientCount = clients.length;

            if (center) {
                const icon = L.divIcon({
                    className: 'custom-region-icon',
                    html: `<div class="marker-region"></div>`,
                    iconSize: [30, 30], iconAnchor: [15, 15]
                });
                const rMarker = L.marker(center, { icon: icon });

                rMarker.bindTooltip(
                    `<div style="font-weight:700;">${regionName}</div>
                     <div style="font-size:0.75rem; color:#64748b;">${clientCount} Clients</div>`,
                    { direction: 'top', offset: [0, -10], className: 'region-tooltip', opacity: 1 }
                );

                rMarker.on('click', () => activateRegion(regionName, center));
                regionMarkers[regionName] = rMarker;

                const cGroup = L.layerGroup();
                clients.forEach(c => {
                    const pinClass = (c.type === 'DepEd') ? 'bg-deped' : 'bg-govt';
                    const badgeClass = (c.type === 'DepEd') ? 'bg-danger' : 'bg-primary';
                    const dIcon = L.divIcon({ className: 'custom-pin', html: `<div class="marker-dot ${pinClass}"></div>`, iconSize: [14, 14], iconAnchor: [7, 7] });

                    const popupContent = `
                        <div class="popup-card">
                            <span class="popup-badge ${badgeClass}">${c.type}</span>
                            <div class="popup-title">${c.name}</div>
                            <div class="popup-city"><i class="bi bi-geo-alt"></i> ${c.city}</div>
                            <div class="popup-region">${c.region}</div>
                        </div>
                    `;

                    const m = L.marker([parseFloat(c.coords[0]), parseFloat(c.coords[1])], { icon: dIcon });
                    m.bindPopup(popupContent, { closeButton: false, offset: [0, -5] });

                    m.on('mouseover', function (e) { this.openPopup(); });
                    m.on('mouseout', function (e) { this.closePopup(); });
                    m.on('click', function (e) {
                        this.openPopup();
                        map.setView(e.latlng, map.getZoom(), { animate: true });
                    });

                    cGroup.addLayer(m);
                });
                clientLayers[regionName] = cGroup;
            }
        });
    }

    function activateRegion(targetRegion, centerCoords) {
        currentActiveRegion = targetRegion;

        map.flyTo(centerCoords, 10, { duration: 1.5 });

        Object.keys(regionMarkers).forEach(rName => {
            if (rName === targetRegion) {
                if (map.hasLayer(regionMarkers[rName])) map.removeLayer(regionMarkers[rName]);
                if (!map.hasLayer(clientLayers[rName])) map.addLayer(clientLayers[rName]);
            } else {
                if (!map.hasLayer(regionMarkers[rName])) map.addLayer(regionMarkers[rName]);
                if (map.hasLayer(clientLayers[rName])) map.removeLayer(clientLayers[rName]);
            }
        });
    }

    function resetToRegionalView() {
        currentActiveRegion = null;

        Object.keys(regionMarkers).forEach(rName => {
            if (!map.hasLayer(regionMarkers[rName])) map.addLayer(regionMarkers[rName]);
            if (map.hasLayer(clientLayers[rName])) map.removeLayer(clientLayers[rName]);
        });
    }

    function flyToRegion(zone) {
        const isMobile = window.innerWidth < 768;
        document.querySelectorAll('.btn-region').forEach(btn => btn.classList.remove('active'));

        const zones = {
            'luzon': { lat: 15.0, lng: 121.0, zoom: isMobile ? 6 : 7 },
            'visayas': { lat: 10.5, lng: 123.5, zoom: isMobile ? 7 : 8 },
            'mindanao': { lat: 7.5, lng: 124.5, zoom: isMobile ? 6 : 7 }
        };
        const loc = zones[zone];
        if(loc) map.flyTo([loc.lat, loc.lng], loc.zoom, { duration: 1.2 });
    }
</script>
</body>
</html>