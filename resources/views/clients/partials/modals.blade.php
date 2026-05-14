<div id="addClientModal" class="hidden fixed inset-0 z-[3000] overflow-hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('addClientModal', false)"></div>

    <div class="flex items-end md:items-center justify-center min-h-full p-0 md:p-4 w-full h-full pointer-events-none">
        <div class="relative transform bg-white text-left shadow-2xl transition-all w-full h-full md:h-auto md:max-h-[90vh] md:max-w-5xl md:rounded-2xl pointer-events-auto flex flex-col">

            <div class="bg-white px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                <h3 class="text-lg font-bold text-slate-800 flex items-center gap-2">
                    <i class="bi bi-geo-alt-fill text-orange-500"></i> New Location
                </h3>
                <button type="button" onclick="toggleModal('addClientModal', false)" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="addClientForm" action="{{ route('clients.store') }}" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf
                <div class="flex-1 overflow-y-auto p-6 custom-scrollbar bg-white">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

                        <div class="lg:col-span-5 space-y-5 order-2 lg:order-1">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Organization</label>
                                    <input type="text" name="name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all placeholder:text-slate-300" required placeholder="e.g. Municipal Hall">
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Type</label>
                                        <select name="client_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm bg-white" required>
                                            <option value="" disabled selected>Select</option>
                                            @foreach($clientTypes as $type)
                                                <option value="{{ $type->name }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Status</label>
                                        <select name="status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm bg-white" required>
                                            <option value="active" selected>Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">City / Municipality</label>
                                    <input type="text" name="city" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all" required placeholder="e.g. Nasugbu">
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Region</label>
                                    <select name="region" class="regionSelect w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm bg-white" required>
                                        <option value="" disabled selected>Select</option>
                                    </select>
                                </div>
                            </div>

                            <input type="hidden" name="latitude" id="add_lat">
                            <input type="hidden" name="longitude" id="add_lng">

                            <div class="bg-blue-50 border border-blue-100 rounded-xl p-4 flex gap-3">
                                <i class="bi bi-info-circle-fill text-blue-500 mt-0.5"></i>
                                <div class="text-xs text-blue-700 leading-relaxed">
                                    <strong>Pin Location:</strong> Use the search bar on the map or tap anywhere to set the exact coordinates.
                                </div>
                            </div>
                        </div>

                        <div class="lg:col-span-7 order-1 lg:order-2">
                            <div class="h-[300px] md:h-[400px] w-full rounded-2xl border border-slate-200 overflow-hidden relative z-0 shadow-inner group">
                                <div id="map-add" class="h-full w-full bg-slate-100"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex justify-end gap-3 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="toggleModal('addClientModal', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-200 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 shadow-lg shadow-slate-900/20 transition-all flex items-center gap-2">
                        <i class="bi bi-check2"></i> Save Location
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

<div id="editClientModal" class="hidden fixed inset-0 z-[3000] overflow-hidden">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal('editClientModal', false)"></div>

    <div class="flex items-end md:items-center justify-center min-h-full p-0 md:p-4 w-full h-full pointer-events-none">
        <div class="relative transform bg-white text-left shadow-2xl transition-all w-full h-full md:h-auto md:max-h-[90vh] md:max-w-5xl md:rounded-2xl pointer-events-auto flex flex-col">

            <div class="bg-white px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0">
                <h3 class="text-lg font-bold text-slate-800">Edit Location</h3>
                <button type="button" onclick="toggleModal('editClientModal', false)" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 hover:bg-slate-100 transition-colors focus:outline-none">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="editForm" method="POST" class="flex flex-col flex-1 overflow-hidden">
                @csrf @method('PUT')
                <div class="flex-1 overflow-y-auto p-6 custom-scrollbar bg-white">
                    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 lg:gap-8">

                        <div class="lg:col-span-5 space-y-5 order-2 lg:order-1">
                            <div class="space-y-4">
                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Organization</label>
                                    <input type="text" name="name" id="edit_name" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all" required>
                                </div>

                                <div class="grid grid-cols-2 gap-4">
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Type</label>
                                        <select name="client_type" id="edit_type" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm bg-white" required>
                                            <option value="" disabled>Select</option>
                                            @foreach($clientTypes as $type)
                                                <option value="{{ $type->name }}">{{ $type->name }}</option>
                                            @endforeach
                                        </select>
                                    </div>
                                    <div>
                                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Status</label>
                                        <select name="status" id="edit_status" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm bg-white" required>
                                            <option value="active">Active</option>
                                            <option value="inactive">Inactive</option>
                                        </select>
                                    </div>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">City / Municipality</label>
                                    <input type="text" name="city" id="edit_city" class="w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all" required>
                                </div>

                                <div>
                                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Region</label>
                                    <select name="region" id="edit_region" class="regionSelect w-full px-4 py-2.5 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm bg-white" required></select>
                                </div>
                            </div>

                            <input type="hidden" name="latitude" id="edit_lat">
                            <input type="hidden" name="longitude" id="edit_lng">
                        </div>

                        <div class="lg:col-span-7 order-1 lg:order-2">
                            <div class="h-[300px] md:h-[400px] w-full rounded-2xl border border-slate-200 overflow-hidden relative z-0 shadow-inner">
                                <div id="map-edit" class="h-full w-full bg-slate-100"></div>
                            </div>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex justify-end gap-3 border-t border-slate-100 shrink-0">
                    <button type="button" onclick="toggleModal('editClientModal', false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-200 transition-colors">Cancel</button>
                    <button type="submit" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 shadow-lg shadow-slate-900/20 transition-all">Update Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>