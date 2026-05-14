@extends('layouts.admin')

@section('title', 'Dashboard | Sales Mapping')
@section('header_title', 'Dashboard Overview')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* --- MAP CONTAINER --- */
    .map-wrapper { position: relative; width: 100%; height: 300px; z-index: 0; }
    @media (min-width: 768px) { .map-wrapper { height: 400px; } }
    #miniMap { width: 100%; height: 100%; background: #e5e7eb; border-radius: 0 0 1rem 1rem; }

    /* --- MARKERS & COLORS --- */
    :root {
        --color-region: #f97316;
        --color-city: #10b981;
    }

    .marker-region {
        width: 24px; height: 24px; border-radius: 50%; border: 2px solid #fff;
        background-color: var(--color-region);
        box-shadow: 0 4px 10px rgba(249, 115, 22, 0.4);
        animation: pulse-orange 2s infinite; cursor: pointer;
    }
    .marker-city {
        width: 16px; height: 16px; border-radius: 50%; border: 2px solid #fff;
        background-color: var(--color-city);
        box-shadow: 0 3px 8px rgba(16, 185, 129, 0.4);
        cursor: pointer; transition: transform 0.2s;
    }
    .marker-city:hover { transform: scale(1.3); z-index: 1000 !important; }

    .marker-dot {
        width: 10px; height: 10px; border-radius: 50%;
        border: 1.5px solid #fff; box-shadow: 0 2px 4px rgba(0,0,0,0.2);
        transition: transform 0.2s;
    }

    @keyframes pulse-orange { 0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.4); } 70% { box-shadow: 0 0 0 8px rgba(249, 115, 22, 0); } 100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); } }

    /* Tooltips */
    .leaflet-tooltip.custom-tooltip { background: transparent; border: none; box-shadow: none; padding: 0; }
    .leaflet-tooltip-top:before { display: none; }
    .tooltip-card-content { background: white; border-radius: 8px; padding: 10px; box-shadow: 0 8px 20px rgba(0,0,0,0.15); text-align: left; min-width: 160px; }

    .popup-badge { font-size: 0.55rem; padding: 2px 6px; border-radius: 50px; font-weight: 700; text-transform: uppercase; color: #fff; display: inline-block; margin-bottom: 4px; }
    .popup-title { font-weight: 700; font-size: 0.8rem; color: #0f172a; margin-bottom: 2px; }
    .popup-city { font-size: 0.7rem; color: #64748b; }
    .region-tooltip { background: rgba(255, 255, 255, 0.95); border: 1px solid #e2e8f0; border-radius: 6px; box-shadow: 0 2px 8px rgba(0,0,0,0.1); font-size: 0.7rem; padding: 4px 8px; text-align: center; font-weight: 700; }

    /* Dashboard Utility */
    .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
</style>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div><div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Clients</div><div class="text-2xl font-bold text-slate-800">{{ number_format($totalClients) }}</div></div>
        <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 shadow-sm"><i class="bi bi-people-fill text-xl"></i></div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div><div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Active Status</div><div class="text-2xl font-bold text-slate-800">{{ number_format($activeClients) }}</div></div>
        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600 shadow-sm"><i class="bi bi-check-circle-fill text-xl"></i></div>
    </div>

    @foreach($typeStats as $stat)
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div><div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">{{ $stat['name'] }}</div><div class="text-2xl font-bold text-slate-800">{{ number_format($stat['count']) }}</div></div>
        <div class="w-12 h-12 rounded-xl flex items-center justify-center shadow-sm" style="background-color: {{ $stat['color'] }}20; color: {{ $stat['color'] }};">
            <i class="bi bi-building-fill text-xl"></i>
        </div>
    </div>
    @endforeach
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-2 space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2"><i class="bi bi-geo-alt-fill text-orange-500"></i> Location Overview</h3>
                <a href="{{ route('map.index') }}" class="text-[10px] font-bold uppercase tracking-wide text-orange-600 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-colors">Open Full Map</a>
            </div>

            <div class="map-wrapper">
                <div id="miniMap"></div>
            </div>
        </div>

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden flex flex-col">
            <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                <h3 class="font-bold text-slate-800 text-sm">Recent Activity</h3>
                <a href="{{ route('clients.index') }}" class="text-xs font-bold text-slate-400 hover:text-orange-600 transition-colors">View All</a>
            </div>
            <div class="overflow-x-auto custom-scrollbar">
                <table class="w-full text-left border-collapse min-w-[600px]">
                    <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-100">
                        <tr>
                            <th class="px-6 py-4">Organization</th>
                            <th class="px-6 py-4">Category</th>
                            <th class="px-6 py-4">City</th>
                            <th class="px-6 py-4 text-right">Date Added</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-slate-100">
                        @foreach($recentClients as $client)
                        @php
                            // Fallback color if the joined type_color is missing
                            $pinColor = $client->type_color ?? '#64748b';
                        @endphp
                        <tr class="hover:bg-orange-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-700 text-sm flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full {{ $client->status === 'active' ? 'bg-green-500' : 'bg-slate-300' }}"></div>
                                    {{ $client->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wide border"
                                      style="background-color: {{ $pinColor }}15; color: {{ $pinColor }}; border-color: {{ $pinColor }}40;">
                                    {{ $client->client_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $client->city }}</td>
                            <td class="px-6 py-4 text-right text-xs text-slate-400 font-mono">{{ $client->created_at->format('M d, Y') }}</td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <div class="space-y-6">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm p-5">
            <h3 class="font-bold text-slate-800 mb-4 text-sm">Quick Actions</h3>
            <div class="grid grid-cols-1 gap-3">
                <a href="{{ route('clients.index') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-orange-200 hover:bg-orange-50 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform"><i class="bi bi-plus-lg text-lg"></i></div>
                    <div><div class="font-bold text-slate-700 text-sm group-hover:text-orange-700">Add New Client</div><div class="text-[10px] text-slate-400">Register a new location</div></div>
                </a>
                <a href="{{ route('clients.export.pdf') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-red-200 hover:bg-red-50 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform"><i class="bi bi-file-earmark-pdf text-lg"></i></div>
                    <div><div class="font-bold text-slate-700 text-sm group-hover:text-red-700">Download Report</div><div class="text-[10px] text-slate-400">Export data as PDF</div></div>
                </a>
            </div>
        </div>
        <div class="bg-slate-900 rounded-2xl p-5 text-white relative overflow-hidden shadow-xl">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>
            <h3 class="font-bold text-sm mb-4 flex items-center gap-2"><i class="bi bi-hdd-rack-fill text-slate-400"></i> System Status</h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-xs"><span class="text-slate-400">Database</span><span class="flex items-center gap-1.5 text-green-400 font-bold bg-green-500/10 px-2 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> Connected</span></div>
                <div class="flex justify-between items-center text-xs"><span class="text-slate-400">Map Service</span><span class="flex items-center gap-1.5 text-green-400 font-bold bg-green-500/10 px-2 py-1 rounded-full"><span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> Online</span></div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let rawData = @json($mapClients);
    let regionMarkers = {};
    let cityMarkers = {};
    let clientLayers = {};
    let currentLevel = 'national';
    let activeRegion = null;
    let activeCity = null;
    let isAnimating = false;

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
        buildLayers();
    });

    function initMap() {
        map = L.map('miniMap', { zoomControl: false, scrollWheelZoom: false }).setView([12.8797, 121.7740], 5);
        L.control.zoom({ position: 'bottomright' }).addTo(map);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', { maxZoom: 19 }).addTo(map);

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
        map.on('click', () => { if (window.innerWidth < 768) map.closePopup(); });
    }

    function buildLayers() {
        let hierarchy = {};
        rawData.forEach(c => {
            let r = c.region || 'Unknown';
            let city = c.city || 'Unknown';
            if (!hierarchy[r]) hierarchy[r] = {};
            if (!hierarchy[r][city]) hierarchy[r][city] = { clients: [], latSum: 0, lngSum: 0, count: 0 };

            hierarchy[r][city].clients.push(c);
            hierarchy[r][city].latSum += parseFloat(c.latitude);
            hierarchy[r][city].lngSum += parseFloat(c.longitude);
            hierarchy[r][city].count++;
        });

        for (let rName in hierarchy) {
            // Level 1: Region Marker
            if (REGION_CENTERS[rName]) {
                let rMarker = L.marker(REGION_CENTERS[rName], {
                    icon: L.divIcon({ className: 'custom-region-icon', html: `<div class="marker-region"></div>`, iconSize: [24, 24], iconAnchor: [12, 12] }),
                    zIndexOffset: 1000
                }).bindTooltip(`${rName}`, { direction: 'top', className: 'region-tooltip', offset: [0, -10] });

                rMarker.on('click', () => { activeRegion = rName; flyToRegion(rName); });
                rMarker.addTo(map);
                regionMarkers[rName] = rMarker;
            }

            for (let cName in hierarchy[rName]) {
                let cityData = hierarchy[rName][cName];
                let avgLat = cityData.latSum / cityData.count;
                let avgLng = cityData.lngSum / cityData.count;
                let cityCenter = [avgLat, avgLng];

                // City Marker
                let cityMarker = L.marker(cityCenter, {
                    icon: L.divIcon({ className: 'custom-city-icon', html: `<div class="marker-city"></div>`, iconSize: [16, 16], iconAnchor: [8, 8] }),
                    zIndexOffset: 500
                }).bindTooltip(`${cName}<br><small>${cityData.count} Clients</small>`, { direction: 'top', className: 'region-tooltip', offset: [0, -10] });

                cityMarker.on('click', () => { activeCity = cName; flyToCity(rName, cName, cityCenter); });
                cityMarkers[`${rName}-${cName}`] = cityMarker;

                // Client Dots
                let clientsGroup = L.layerGroup();
                cityData.clients.forEach(c => {
                    let typeName = c.client_type || c.type || 'Unknown';
                    let pinColor = c.color_code || '#94a3b8'; // Dynamic Color from DB Left Join

                    // Use inline styles to inject dynamic color
                    let dIcon = L.divIcon({
                        className: 'custom-pin',
                        html: `<div class="marker-dot" style="background-color: ${pinColor};"></div>`,
                        iconSize: [10, 10], iconAnchor: [5, 5]
                    });

                    let m = L.marker([parseFloat(c.latitude), parseFloat(c.longitude)], { icon: dIcon });

                    let content = `
                        <div class="tooltip-card-content">
                            <span class="popup-badge" style="background-color: ${pinColor}; color: #fff;">${typeName}</span>
                            <div class="popup-title">${c.name}</div>
                            <div class="popup-city">
                                <i class="bi bi-geo-alt"></i> ${c.city}
                                <div style="font-size: 0.65rem; color: #94a3b8; margin-top: 4px; padding-top: 4px; border-top: 1px solid #f1f5f9;">${c.region}</div>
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

    function renderNational() {
        currentLevel = 'national';
        activeRegion = null; activeCity = null;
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
</script>
@endpush