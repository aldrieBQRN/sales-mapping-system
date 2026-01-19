@extends('layouts.admin')

@section('title', 'Dashboard | Sales Mapping')
@section('header_title', 'Dashboard Overview')

@section('content')

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />

<style>
    /* --- MAP & UI STYLES --- */
    :root {
        --color-region: #f97316;
        --color-deped: #dc2626;
        --color-govt: #2563eb;
    }

    /* Pulsing Map Marker (Region) */
    .marker-region {
        width: 30px; height: 30px;
        border-radius: 50%; border: 3px solid #fff;
        background-color: var(--color-region);
        box-shadow: 0 5px 15px rgba(249, 115, 22, 0.4);
        animation: pulse-orange 2s infinite;
        cursor: pointer;
        transition: transform 0.2s;
    }
    .marker-region:hover { transform: scale(1.1); }

    /* Client Pin Styles */
    .marker-dot {
        width: 14px; height: 14px;
        border-radius: 50%; border: 2px solid #fff;
        box-shadow: 0 3px 6px rgba(0,0,0,0.2);
        cursor: pointer;
    }
    .bg-deped { background-color: var(--color-deped); }
    .bg-govt { background-color: var(--color-govt); }

    @keyframes pulse-orange {
        0% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0.4); }
        70% { box-shadow: 0 0 0 12px rgba(249, 115, 22, 0); }
        100% { box-shadow: 0 0 0 0 rgba(249, 115, 22, 0); }
    }

    /* Mini Map Height Control */
    #miniMap { height: 300px; width: 100%; z-index: 1; background: #e5e7eb; }
    @media (min-width: 768px) { #miniMap { height: 400px; } }

    /* Custom Scrollbar for Tables */
    .custom-scrollbar::-webkit-scrollbar { height: 6px; width: 6px; }
    .custom-scrollbar::-webkit-scrollbar-track { background: #f1f5f9; }
    .custom-scrollbar::-webkit-scrollbar-thumb { background: #cbd5e1; border-radius: 3px; }
    .custom-scrollbar::-webkit-scrollbar-thumb:hover { background: #94a3b8; }

    /* Popup Styles */
    .leaflet-popup-content-wrapper { border-radius: 12px; padding: 0; overflow: hidden; pointer-events: none; }
    .leaflet-popup-content { margin: 0; width: 200px !important; }
    .popup-card { padding: 12px; font-family: 'Inter', sans-serif; }
    .popup-badge { font-size: 0.6rem; padding: 2px 6px; border-radius: 4px; font-weight: 700; text-transform: uppercase; color: #fff; margin-bottom: 4px; display: inline-block; }
    .popup-title { font-weight: 700; font-size: 0.9rem; color: #0f172a; margin-bottom: 2px; }
    .popup-loc { font-size: 0.75rem; color: #64748b; }
</style>

<div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4 mb-6">
    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div>
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Total Clients</div>
            <div class="text-2xl font-bold text-slate-800">{{ number_format($totalClients) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-orange-50 flex items-center justify-center text-orange-600 shadow-sm">
            <i class="bi bi-people-fill text-xl"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div>
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Active Status</div>
            <div class="text-2xl font-bold text-slate-800">{{ number_format($activeClients) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-green-50 flex items-center justify-center text-green-600 shadow-sm">
            <i class="bi bi-check-circle-fill text-xl"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div>
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">DepEd</div>
            <div class="text-2xl font-bold text-slate-800">{{ number_format($depedCount) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-red-50 flex items-center justify-center text-red-600 shadow-sm">
            <i class="bi bi-building-fill text-xl"></i>
        </div>
    </div>

    <div class="bg-white p-5 rounded-2xl border border-slate-200 shadow-sm flex items-center justify-between hover:shadow-md transition-shadow">
        <div>
            <div class="text-[10px] font-bold text-slate-400 uppercase tracking-wider mb-1">Government</div>
            <div class="text-2xl font-bold text-slate-800">{{ number_format($govCount) }}</div>
        </div>
        <div class="w-12 h-12 rounded-xl bg-blue-50 flex items-center justify-center text-blue-600 shadow-sm">
            <i class="bi bi-bank2 text-xl"></i>
        </div>
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

    <div class="lg:col-span-2 space-y-6">

        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <div class="px-5 py-4 border-b border-slate-100 flex justify-between items-center bg-white">
                <h3 class="font-bold text-slate-800 text-sm flex items-center gap-2">
                    <i class="bi bi-geo-alt-fill text-orange-500"></i> Location Overview
                </h3>
                <a href="{{ route('map.index') }}" class="text-[10px] font-bold uppercase tracking-wide text-orange-600 bg-orange-50 hover:bg-orange-100 px-3 py-1.5 rounded-lg transition-colors">
                    Open Full Map
                </a>
            </div>
            <div id="miniMap" class="relative z-0"></div>
            <div class="lg:hidden px-4 py-2 bg-slate-50 border-t border-slate-100 text-[10px] text-center text-slate-400 italic">
                <i class="bi bi-hand-index-thumb"></i> Tap a region circle to see clients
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
                        <tr class="hover:bg-orange-50/50 transition-colors group">
                            <td class="px-6 py-4">
                                <div class="font-semibold text-slate-700 text-sm flex items-center gap-2">
                                    <div class="w-2 h-2 rounded-full {{ $client->status === 'active' ? 'bg-green-500' : 'bg-slate-300' }}"></div>
                                    {{ $client->name }}
                                </div>
                            </td>
                            <td class="px-6 py-4">
                                <span class="px-2.5 py-1 rounded-md text-[10px] font-bold uppercase tracking-wide border {{ $client->client_type == 'DepEd' ? 'bg-red-50 text-red-600 border-red-100' : 'bg-blue-50 text-blue-600 border-blue-100' }}">
                                    {{ $client->client_type }}
                                </span>
                            </td>
                            <td class="px-6 py-4 text-xs text-slate-600">{{ $client->city }}</td>
                            <td class="px-6 py-4 text-right text-xs text-slate-400 font-mono">
                                {{ $client->created_at->format('M d, Y') }}
                            </td>
                        </tr>
                        @endforeach

                        @if($recentClients->isEmpty())
                        <tr>
                            <td colspan="4" class="px-6 py-8 text-center text-sm text-slate-400 italic">No recent activity found.</td>
                        </tr>
                        @endif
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
                    <div class="w-10 h-10 rounded-lg bg-orange-100 text-orange-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <i class="bi bi-plus-lg text-lg"></i>
                    </div>
                    <div>
                        <div class="font-bold text-slate-700 text-sm group-hover:text-orange-700">Add New Client</div>
                        <div class="text-[10px] text-slate-400">Register a new location</div>
                    </div>
                </a>

                <a href="{{ route('clients.export.pdf') }}" class="flex items-center gap-3 p-3.5 rounded-xl border border-slate-200 hover:border-red-200 hover:bg-red-50 transition-all group">
                    <div class="w-10 h-10 rounded-lg bg-red-100 text-red-600 flex items-center justify-center shadow-sm group-hover:scale-110 transition-transform">
                        <i class="bi bi-file-earmark-pdf text-lg"></i>
                    </div>
                    <div>
                        <div class="font-bold text-slate-700 text-sm group-hover:text-red-700">Download Report</div>
                        <div class="text-[10px] text-slate-400">Export data as PDF</div>
                    </div>
                </a>
            </div>
        </div>

        <div class="bg-slate-900 rounded-2xl p-5 text-white relative overflow-hidden shadow-xl">
            <div class="absolute -top-6 -right-6 w-24 h-24 rounded-full bg-white/10 blur-xl"></div>

            <h3 class="font-bold text-sm mb-4 flex items-center gap-2">
                <i class="bi bi-hdd-rack-fill text-slate-400"></i> System Status
            </h3>
            <div class="space-y-4">
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Database</span>
                    <span class="flex items-center gap-1.5 text-green-400 font-bold bg-green-500/10 px-2 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> Connected
                    </span>
                </div>
                <div class="flex justify-between items-center text-xs">
                    <span class="text-slate-400">Map Service</span>
                    <span class="flex items-center gap-1.5 text-green-400 font-bold bg-green-500/10 px-2 py-1 rounded-full">
                        <span class="w-1.5 h-1.5 rounded-full bg-green-400 animate-pulse"></span> Online
                    </span>
                </div>
            </div>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
    let map;
    let masterData = @json($mapClients);
    let regionMarkers = {};
    let clientLayers = {};
    let currentActiveRegion = null;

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
        // Initialize Map
        map = L.map('miniMap', { zoomControl: false, scrollWheelZoom: false }).setView([12.8797, 121.7740], 5);
        L.control.zoom({ position: 'bottomright' }).addTo(map);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', { maxZoom: 19 }).addTo(map);

        // Reset view when zooming out
        map.on('zoomend', () => {
            if (map.getZoom() < 8 && currentActiveRegion !== null) {
                resetToRegionalView();
            }
        });
    }

    function buildLayers() {
        const grouped = {};
        masterData.forEach(c => {
            if (!grouped[c.region]) grouped[c.region] = [];
            grouped[c.region].push(c);
        });

        Object.keys(grouped).forEach(regionName => {
            const clients = grouped[regionName];
            const center = REGION_CENTERS[regionName];

            if (center) {
                // 1. Create Region Marker
                const icon = L.divIcon({
                    className: 'custom-region-icon',
                    html: `<div class="marker-region"></div>`,
                    iconSize: [30, 30], iconAnchor: [15, 15]
                });

                const rMarker = L.marker(center, { icon: icon });

                rMarker.bindTooltip(
                    `<div style="font-weight:700;">${regionName}</div>
                     <div style="font-size:0.75rem; color:#64748b;">${clients.length} Clients</div>`,
                    { direction: 'top', offset: [0, -10], className: 'region-tooltip', opacity: 1 }
                );

                // Add Click Event to Drill Down
                rMarker.on('click', () => activateRegion(regionName, center));

                regionMarkers[regionName] = rMarker;
                rMarker.addTo(map);

                // 2. Create Client Layer Group (Initially Hidden)
                const cGroup = L.layerGroup();
                clients.forEach(c => {
                    const pinColor = c.client_type === 'DepEd' ? 'bg-deped' : 'bg-govt';
                    const badgeColor = c.client_type === 'DepEd' ? 'bg-red-500' : 'bg-blue-500';

                    const dIcon = L.divIcon({
                        className: 'custom-pin',
                        html: `<div class="marker-dot ${pinColor}"></div>`,
                        iconSize: [14, 14], iconAnchor: [7, 7]
                    });

                    const m = L.marker([parseFloat(c.latitude), parseFloat(c.longitude)], { icon: dIcon });

                    const popupContent = `
                        <div class="popup-card">
                            <span class="popup-badge ${badgeColor}">${c.client_type}</span>
                            <div class="popup-title">${c.name}</div>
                            <div class="popup-loc"><i class="bi bi-geo-alt"></i> ${c.city}</div>
                        </div>
                    `;
                    m.bindPopup(popupContent, { closeButton: false, offset: [0, -5] });

                    // --- INTERACTIONS ---
                    // 1. Hover (Desktop)
                    m.on('mouseover', function (e) { this.openPopup(); });
                    m.on('mouseout', function (e) { this.closePopup(); });

                    // 2. Click (Mobile/Desktop) - Centers the map
                    m.on('click', function (e) {
                        this.openPopup();
                        map.flyTo(e.latlng, map.getZoom(), { duration: 0.5 });
                    });

                    // 3. Long Press (Mobile Context Menu) - Centers the map
                    m.on('contextmenu', function (e) {
                        this.openPopup();
                        map.flyTo(e.latlng, map.getZoom(), { duration: 0.5 });
                    });

                    cGroup.addLayer(m);
                });
                clientLayers[regionName] = cGroup;
            }
        });
    }

    function activateRegion(targetRegion, centerCoords) {
        currentActiveRegion = targetRegion;

        // Zoom in nicely
        map.flyTo(centerCoords, 9, { duration: 1.2 });

        // Swap markers: Hide ALL regions, Show specific client layer
        Object.keys(regionMarkers).forEach(rName => {
            if (map.hasLayer(regionMarkers[rName])) map.removeLayer(regionMarkers[rName]);
        });

        if (clientLayers[targetRegion]) {
            map.addLayer(clientLayers[targetRegion]);
        }
    }

    function resetToRegionalView() {
        currentActiveRegion = null;

        // Remove all client layers
        Object.values(clientLayers).forEach(layer => {
            if (map.hasLayer(layer)) map.removeLayer(layer);
        });

        // Show all region markers
        Object.values(regionMarkers).forEach(marker => {
            if (!map.hasLayer(marker)) map.addLayer(marker);
        });
    }
</script>
@endpush