@extends('layouts.admin')

@section('title', 'Manage Clients | Sales Mapping')
@section('header_title', 'Client Management')

@section('content')
<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<link rel="stylesheet" href="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.css" />

<style>
    .leaflet-control-geocoder { border: none !important; box-shadow: 0 4px 6px -1px rgba(0,0,0,0.1) !important; border-radius: 0.5rem !important; }
    .leaflet-control-geocoder-form input { outline: none; padding: 0.5rem; border-radius: 0.5rem; width: 100%; }
    .leaflet-control-geocoder-alternatives { background: white; border-radius: 0.5rem; margin-top: 4px; padding: 0; list-style: none; box-shadow: 0 10px 15px -3px rgba(0,0,0,0.1); width: 260px; }
    .leaflet-control-geocoder-alternatives li { padding: 8px 12px; border-bottom: 1px solid #f1f5f9; font-size: 0.875rem; cursor: pointer; }
    .leaflet-control-geocoder-alternatives li:hover { background-color: #fff7ed; color: #ea580c; }
    .table-loading { opacity: 0.5; pointer-events: none; }
</style>

<div class="bg-white border border-slate-200 rounded-2xl shadow-sm flex flex-col h-auto lg:h-full relative">

    <div class="p-4 border-b border-slate-200 bg-white rounded-t-2xl z-40">
        <form id="filterForm" onsubmit="event.preventDefault();">

            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-12 gap-3">

                <div class="md:col-span-2 lg:col-span-4 relative group">
                    <i class="bi bi-search absolute left-3.5 top-1/2 -translate-y-1/2 text-slate-400 group-focus-within:text-orange-500 transition-colors"></i>
                    <input type="text" id="searchInput"
                        class="h-11 w-full pl-10 pr-4 rounded-xl border border-slate-200 bg-slate-50/50 text-sm focus:bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none transition-all placeholder:text-slate-400"
                        placeholder="Search clients..." value="{{ request('search') }}" oninput="debounceSearch()" autocomplete="off">
                </div>

                <div class="md:col-span-1 lg:col-span-5 grid grid-cols-2 gap-2">
                    <select id="filterCategory" onchange="performSearch()" class="h-11 w-full px-3 rounded-xl border border-slate-200 text-sm bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none cursor-pointer hover:border-orange-300 transition-colors">
                        <option value="">Type: All</option>
                        @foreach($clientTypes as $type)
                            <option value="{{ $type->name }}" {{ request('category') == $type->name ? 'selected' : '' }}>
                                {{ $type->name }}
                            </option>
                        @endforeach
                    </select>

                    <select id="filterRegion" onchange="performSearch()" class="h-11 w-full px-3 rounded-xl border border-slate-200 text-sm bg-white focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none cursor-pointer hover:border-orange-300 transition-colors">
                        <option value="">Region: All</option>
                        </select>
                </div>

                <div class="md:col-span-1 lg:col-span-3 flex gap-2">
                    <button type="button" onclick="exportPdf()" class="h-11 flex-1 flex items-center justify-center gap-2 bg-white border border-slate-200 text-slate-600 hover:bg-red-50 hover:text-red-600 hover:border-red-200 font-semibold px-4 rounded-xl transition-all shadow-sm">
                        <i class="bi bi-file-earmark-pdf text-lg"></i> <span class="text-sm">PDF</span>
                    </button>
                    <button type="button" onclick="toggleModal('addClientModal')" class="h-11 flex-1 flex items-center justify-center gap-2 bg-gradient-to-r from-orange-500 to-orange-600 hover:from-orange-600 hover:to-orange-700 text-white font-semibold px-5 rounded-xl transition-all shadow-md shadow-orange-500/20 whitespace-nowrap">
                        <i class="bi bi-plus-lg"></i> <span class="text-sm">Add</span>
                    </button>
                </div>
            </div>
        </form>
    </div>

    <div class="relative w-full bg-white flex-1 lg:overflow-y-auto overflow-x-auto custom-scrollbar">
        <table class="w-full text-left border-collapse min-w-full">
            <thead class="hidden lg:table-header-group bg-slate-50 text-xs uppercase font-bold text-slate-500 sticky top-0 z-10 shadow-sm">
                <tr>
                    <th class="px-6 py-4 border-b border-slate-200 tracking-wider whitespace-nowrap">Organization</th>
                    <th class="px-6 py-4 border-b border-slate-200 tracking-wider whitespace-nowrap">Category</th>
                    <th class="px-6 py-4 border-b border-slate-200 tracking-wider whitespace-nowrap">Location</th>
                    <th class="px-6 py-4 border-b border-slate-200 tracking-wider whitespace-nowrap">Status</th>
                    <th class="px-6 py-4 border-b border-slate-200 tracking-wider text-right whitespace-nowrap">Actions</th>
                </tr>
            </thead>
            <tbody id="clientTableBody" class="block lg:table-row-group p-4 lg:p-0 space-y-4 lg:space-y-0">
                @include('clients.partials.rows', ['clients' => $clients])
            </tbody>
        </table>
    </div>

    <div id="paginationContainer" class="p-4 border-t border-slate-200 bg-white flex flex-col sm:flex-row justify-between items-center gap-4 rounded-b-2xl">
        <div class="text-xs sm:text-sm text-slate-500 text-center sm:text-left order-2 sm:order-1">
            Showing <span class="font-bold text-slate-700">{{ $clients->firstItem() ?? 0 }}</span> - <span class="font-bold text-slate-700">{{ $clients->lastItem() ?? 0 }}</span> of {{ $clients->total() }}
        </div>
        <div class="w-full sm:w-auto flex justify-center order-1 sm:order-2">
            {{ $clients->onEachSide(1)->links() }}
        </div>
    </div>
</div>

@include('clients.partials.modals')

@endsection

@push('scripts')
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script src="https://unpkg.com/leaflet-control-geocoder/dist/Control.Geocoder.js"></script>
<script>
    let addMap, editMap, addMarker, editMarker;
    const defaultCenter = [12.8797, 121.7740];

    @if(session('success'))
        Swal.fire({ title: 'Success!', text: "{{ session('success') }}", icon: 'success', confirmButtonColor: '#f97316' });
    @endif

    function toggleModal(modalId, show = true) {
        const modal = document.getElementById(modalId);
        if(show) {
            modal.classList.remove('hidden');
            modal.classList.add('flex');
            document.body.style.overflow = 'hidden';
            if(modalId === 'addClientModal') initAddMap();
            if(modalId === 'editClientModal') setTimeout(() => { if(editMap) editMap.invalidateSize(); }, 300);
        } else {
            modal.classList.add('hidden');
            modal.classList.remove('flex');
            document.body.style.overflow = '';
        }
    }

    function confirmDelete(id) {
        Swal.fire({
            title: 'Delete Client?', text: "This action is irreversible.", icon: 'warning',
            showCancelButton: true, confirmButtonColor: '#dc2626', confirmButtonText: 'Yes, delete it'
        }).then((result) => { if (result.isConfirmed) document.getElementById('delete-form-'+id).submit(); });
    }

    function exportPdf() {
        let search = document.getElementById('searchInput').value;
        let category = document.getElementById('filterCategory').value;
        let region = document.getElementById('filterRegion').value;
        let params = new URLSearchParams({ search: search, category: category, region: region });
        window.location.href = "{{ route('clients.export.pdf') }}?" + params.toString();
    }

    let timeout;
    function debounceSearch() { clearTimeout(timeout); timeout = setTimeout(() => { performSearch(); }, 500); }

    function performSearch() {
        let search = document.getElementById('searchInput').value;
        let category = document.getElementById('filterCategory').value;
        let region = document.getElementById('filterRegion').value;
        let url = "{{ route('clients.index') }}";
        let params = new URLSearchParams({ search: search, category: category, region: region });
        let tbody = document.getElementById('clientTableBody');
        tbody.classList.add('table-loading');
        fetch(`${url}?${params.toString()}`, { headers: { 'X-Requested-With': 'XMLHttpRequest' } })
        .then(response => response.text())
        .then(html => {
            let parser = new DOMParser();
            let doc = parser.parseFromString(html, 'text/html');
            tbody.innerHTML = doc.getElementById('clientTableBody').innerHTML;
            document.getElementById('paginationContainer').innerHTML = doc.getElementById('paginationContainer').innerHTML;
            window.history.pushState({}, '', `${url}?${params.toString()}`);
        })
        .finally(() => { tbody.classList.remove('table-loading'); });
    }

    const phRegions = [ "National Capital Region (NCR)", "Cordillera Administrative Region (CAR)", "Region I (Ilocos Region)", "Region II (Cagayan Valley)", "Region III (Central Luzon)", "Region IV-A (CALABARZON)", "Region IV-B (MIMAROPA)", "Region V (Bicol Region)", "Region VI (Western Visayas)", "Region VII (Central Visayas)", "Region VIII (Eastern Visayas)", "Region IX (Zamboanga Peninsula)", "Region X (Northern Mindanao)", "Region XI (Davao Region)", "Region XII (SOCCSKSARGEN)", "Region XIII (Caraga)", "Bangsamoro Autonomous Region in Muslim Mindanao (BARMM)" ];

    const filterReg = document.getElementById('filterRegion');
    if(filterReg.options.length <= 1) {
        phRegions.forEach(r => {
            let opt = document.createElement('option');
            opt.value = r;
            opt.text = r;
            // Retain selected region filter on pagination/reload
            if (r === "{{ request('region') }}") opt.selected = true;
            filterReg.appendChild(opt);
        });
    }

    function setupMap(id, callback) {
        if(document.getElementById(id)._leaflet_id) return;
        let m = L.map(id, { zoomControl: false }).setView(defaultCenter, 5);
        L.control.zoom({ position: 'bottomright' }).addTo(m);
        L.tileLayer('https://{s}.basemaps.cartocdn.com/rastertiles/voyager/{z}/{x}/{y}{r}.png', { maxZoom: 19 }).addTo(m);
        let geocoder = L.Control.Geocoder.nominatim({ geocodingQueryParams: { countrycodes: 'ph' } });
        L.Control.geocoder({ geocoder: geocoder, position: 'topleft', placeholder: "Search location...", collapsed: false, defaultMarkGeocode: false })
        .on('markgeocode', function(e) { let latlng = e.geocode.center; m.setView(latlng, 16); callback({ latlng: latlng }); }).addTo(m);
        m.on('click', callback);
        return m;
    }

    function initAddMap() {
        setTimeout(() => {
            if (!addMap) {
                addMap = setupMap('map-add', function(e) {
                    document.getElementById('add_lat').value = e.latlng.lat.toFixed(6);
                    document.getElementById('add_lng').value = e.latlng.lng.toFixed(6);
                    if(addMarker) addMarker.setLatLng(e.latlng); else addMarker = L.marker(e.latlng).addTo(addMap);
                });
            }
            addMap.invalidateSize();
        }, 300);
    }

    window.openEditModal = function(c) {
        document.getElementById('editForm').action = "{{ route('clients.update', ':id') }}".replace(':id', c.id);
        document.getElementById('edit_name').value = c.name;
        document.getElementById('edit_type').value = c.client_type;
        document.getElementById('edit_status').value = c.status;
        document.getElementById('edit_city').value = c.city;
        document.getElementById('edit_lat').value = c.latitude;
        document.getElementById('edit_lng').value = c.longitude;

        let rSelect = document.getElementById('edit_region');
        rSelect.innerHTML = '<option value="" disabled>Select</option>';
        phRegions.forEach(r => { let opt = document.createElement('option'); opt.value = r; opt.text = r; rSelect.appendChild(opt); });
        rSelect.value = c.region;

        toggleModal('editClientModal', true);

        setTimeout(() => {
            let loc = [parseFloat(c.latitude), parseFloat(c.longitude)];
            if(!editMap) {
                editMap = setupMap('map-edit', function(e) {
                    document.getElementById('edit_lat').value = e.latlng.lat.toFixed(6);
                    document.getElementById('edit_lng').value = e.latlng.lng.toFixed(6);
                    editMarker.setLatLng(e.latlng);
                });
            }
            editMap.setView(loc, 15);
            if(editMarker) editMarker.setLatLng(loc); else editMarker = L.marker(loc).addTo(editMap);
            editMap.invalidateSize();
        }, 300);
    };

    const addRSelect = document.querySelector('.regionSelect');
    if(addRSelect && addRSelect.options.length <= 1) phRegions.forEach(r => { let opt = document.createElement('option'); opt.value = r; opt.text = r; addRSelect.appendChild(opt); });
</script>
@endpush