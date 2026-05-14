@extends('layouts.admin')
@section('title', 'Map Pin Types | Sales Mapping')
@section('header_title', 'Manage Map Pin Types')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-6">
    <div class="lg:col-span-1 space-y-6">
        <form id="addTypeForm" class="bg-white border border-slate-200 rounded-2xl shadow-sm p-6 relative">
            <h3 class="font-bold text-slate-800 mb-4 flex items-center gap-2">
                <i class="bi bi-plus-circle-fill text-orange-500"></i> Add New Pin Type
            </h3>

            <div id="addFormErrors" class="hidden mb-4 p-3 rounded-lg bg-red-50 text-red-600 text-xs font-bold border border-red-100"></div>

            <div class="space-y-4">
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Type Name</label>
                    <input type="text" id="add_name" required placeholder="e.g. Hospital" class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                </div>
                <div>
                    <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Pin Color</label>
                    <div class="flex items-center gap-3 bg-slate-50 p-2 rounded-xl border border-slate-200">
                        <input type="color" id="add_color" value="#f97316" class="h-9 w-12 rounded cursor-pointer border-0 bg-transparent">
                        <span class="text-xs text-slate-500 font-medium">Click to pick color</span>
                    </div>
                </div>
                <button type="submit" id="addSubmitBtn" class="w-full bg-slate-900 text-white font-bold py-3 rounded-xl mt-2 hover:bg-slate-800 transition-colors shadow-lg shadow-slate-900/20 flex justify-center items-center gap-2">
                    <i class="bi bi-floppy-fill"></i> Save Pin Type
                </button>
            </div>
        </form>
    </div>

    <div class="lg:col-span-2">
        <div class="bg-white border border-slate-200 rounded-2xl shadow-sm overflow-hidden">
            <table class="w-full text-left border-collapse">
                <thead class="bg-slate-50 text-[10px] uppercase font-bold text-slate-500 border-b border-slate-100">
                    <tr>
                        <th class="px-6 py-4">Pin Preview</th>
                        <th class="px-6 py-4">Type Name</th>
                        <th class="px-6 py-4 text-right">Actions</th>
                    </tr>
                </thead>
                <tbody id="typesTableBody" class="divide-y divide-slate-100">
                    @forelse($types as $type)
                    <tr id="type-row-{{ $type->id }}" class="hover:bg-slate-50 transition-colors">
                        <td class="px-6 py-4">
                            <div class="flex items-center gap-3">
                                <div id="preview-color-{{ $type->id }}" class="w-6 h-6 rounded-full border-2 border-white shadow-md" style="background-color: {{ $type->color_code }};"></div>
                                <span id="text-color-{{ $type->id }}" class="text-xs font-mono font-bold text-slate-400 bg-white border border-slate-200 px-2 py-1 rounded-md">{{ $type->color_code }}</span>
                            </div>
                        </td>
                        <td class="px-6 py-4 font-bold text-slate-800 text-sm" id="text-name-{{ $type->id }}">{{ $type->name }}</td>
                        <td class="px-6 py-4 text-right">
                            <div class="flex justify-end gap-2">
                                <button type="button" onclick="openEditModal({{ $type->id }}, '{{ addslashes($type->name) }}', '{{ $type->color_code }}')" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-orange-600 hover:bg-orange-50 hover:border-orange-200 transition-colors flex items-center justify-center">
                                    <i class="bi bi-pencil-square"></i>
                                </button>
                                <button type="button" onclick="deleteType({{ $type->id }})" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-red-600 hover:bg-red-50 hover:border-red-200 transition-colors flex items-center justify-center">
                                    <i class="bi bi-trash3"></i>
                                </button>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr id="empty-row">
                        <td colspan="3" class="px-6 py-8 text-center text-sm text-slate-400 italic">No pin types created yet.</td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>

<div id="editTypeModal" class="hidden fixed inset-0 z-[3000] overflow-hidden" role="dialog" aria-modal="true">
    <div class="fixed inset-0 bg-slate-900/60 backdrop-blur-sm transition-opacity" onclick="toggleModal(false)"></div>

    <div class="flex items-center justify-center min-h-full p-4 w-full h-full pointer-events-none">
        <div class="relative transform bg-white text-left shadow-2xl transition-all w-full max-w-md rounded-2xl pointer-events-auto flex flex-col">

            <div class="bg-white px-6 py-4 border-b border-slate-100 flex items-center justify-between shrink-0 rounded-t-2xl">
                <h3 class="text-lg font-bold text-slate-800">Edit Pin Type</h3>
                <button type="button" onclick="toggleModal(false)" class="w-8 h-8 flex items-center justify-center rounded-full bg-slate-50 text-slate-400 hover:text-slate-600 transition-colors">
                    <i class="bi bi-x-lg"></i>
                </button>
            </div>

            <form id="editTypeForm" class="flex flex-col">
                <div class="p-6 space-y-4">
                    <div id="editFormErrors" class="hidden p-3 rounded-lg bg-red-50 text-red-600 text-xs font-bold border border-red-100"></div>

                    <input type="hidden" id="edit_id">

                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Type Name</label>
                        <input type="text" id="edit_name" required class="w-full h-11 px-4 rounded-xl border border-slate-200 focus:border-orange-500 focus:ring-2 focus:ring-orange-100 outline-none text-sm transition-all">
                    </div>
                    <div>
                        <label class="block text-xs font-bold text-slate-500 uppercase mb-1.5">Pin Color</label>
                        <div class="flex items-center gap-3 bg-slate-50 p-2 rounded-xl border border-slate-200">
                            <input type="color" id="edit_color" class="h-9 w-12 rounded cursor-pointer border-0 bg-transparent">
                            <span class="text-xs text-slate-500 font-medium">Click to change color</span>
                        </div>
                    </div>
                </div>

                <div class="bg-slate-50 px-6 py-4 flex justify-end gap-3 border-t border-slate-100 rounded-b-2xl">
                    <button type="button" onclick="toggleModal(false)" class="px-5 py-2.5 rounded-xl text-sm font-semibold text-slate-600 hover:bg-slate-200 transition-colors">Cancel</button>
                    <button type="submit" id="editSubmitBtn" class="px-6 py-2.5 rounded-xl text-sm font-bold text-white bg-slate-900 hover:bg-slate-800 transition-all flex items-center gap-2">
                        <i class="bi bi-check2"></i> Update
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script>
    // AJAX Setup Headers
    const csrfToken = document.querySelector('meta[name="csrf-token"]').getAttribute('content');
    const headers = {
        'Content-Type': 'application/json',
        'X-CSRF-TOKEN': csrfToken,
        'Accept': 'application/json'
    };

    // DOM Elements
    const addForm = document.getElementById('addTypeForm');
    const editForm = document.getElementById('editTypeForm');
    const tableBody = document.getElementById('typesTableBody');

    // === ADD PIN TYPE (AJAX) ===
    addForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const btn = document.getElementById('addSubmitBtn');
        const errBox = document.getElementById('addFormErrors');

        btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i> Saving...';
        errBox.classList.add('hidden');

        try {
            const response = await fetch("{{ route('client-types.store') }}", {
                method: 'POST',
                headers: headers,
                body: JSON.stringify({
                    name: document.getElementById('add_name').value,
                    color_code: document.getElementById('add_color').value
                })
            });

            const data = await response.json();

            if (!response.ok) throw data;

            // Success SA2
            Swal.fire({ icon: 'success', title: 'Added!', text: data.message, confirmButtonColor: '#0f172a' });

            // Dynamically Add Row
            removeEmptyRow();
            tableBody.insertAdjacentHTML('afterbegin', generateRowHTML(data.type));

            // Reset form
            addForm.reset();
            document.getElementById('add_color').value = "#f97316";

        } catch (error) {
            errBox.classList.remove('hidden');
            errBox.innerText = error.message || error.errors?.name?.[0] || "An error occurred.";
        } finally {
            btn.disabled = false; btn.innerHTML = '<i class="bi bi-floppy-fill"></i> Save Pin Type';
        }
    });

    // === EDIT MODAL LOGIC ===
    function toggleModal(show) {
        const modal = document.getElementById('editTypeModal');
        if(show) {
            modal.classList.remove('hidden'); modal.classList.add('flex');
            document.getElementById('editFormErrors').classList.add('hidden');
        } else {
            modal.classList.add('hidden'); modal.classList.remove('flex');
        }
    }

    function openEditModal(id, name, color) {
        document.getElementById('edit_id').value = id;
        document.getElementById('edit_name').value = name;
        document.getElementById('edit_color').value = color;
        toggleModal(true);
    }

    // === UPDATE PIN TYPE (AJAX) ===
    editForm.addEventListener('submit', async function(e) {
        e.preventDefault();
        const id = document.getElementById('edit_id').value;
        const btn = document.getElementById('editSubmitBtn');
        const errBox = document.getElementById('editFormErrors');

        btn.disabled = true; btn.innerHTML = '<i class="bi bi-hourglass-split animate-spin"></i> Updating...';
        errBox.classList.add('hidden');

        try {
            const response = await fetch(`/client-types/${id}`, {
                method: 'PUT',
                headers: headers,
                body: JSON.stringify({
                    name: document.getElementById('edit_name').value,
                    color_code: document.getElementById('edit_color').value
                })
            });

            const data = await response.json();
            if (!response.ok) throw data;

            // Success SA2
            Swal.fire({ icon: 'success', title: 'Updated!', text: data.message, confirmButtonColor: '#0f172a' });

            // Update Table Row Dynamically
            document.getElementById(`text-name-${id}`).innerText = data.type.name;
            document.getElementById(`text-color-${id}`).innerText = data.type.color_code;
            document.getElementById(`preview-color-${id}`).style.backgroundColor = data.type.color_code;

            // Update the Edit Button parameters
            const rowBtn = document.querySelector(`#type-row-${id} button[onclick^="openEditModal"]`);
            rowBtn.setAttribute('onclick', `openEditModal(${id}, '${data.type.name.replace(/'/g, "\\'")}', '${data.type.color_code}')`);

            toggleModal(false);

        } catch (error) {
            errBox.classList.remove('hidden');
            errBox.innerText = error.message || error.errors?.name?.[0] || "An error occurred.";
        } finally {
            btn.disabled = false; btn.innerHTML = '<i class="bi bi-check2"></i> Update';
        }
    });

    // === DELETE PIN TYPE (AJAX) ===
    function deleteType(id) {
        Swal.fire({
            title: 'Delete this Pin Type?',
            text: "Are you sure you want to remove it from the map?",
            icon: 'warning',
            showCancelButton: true,
            confirmButtonColor: '#dc2626',
            cancelButtonColor: '#94a3b8',
            confirmButtonText: 'Yes, delete it!'
        }).then(async (result) => {
            if (result.isConfirmed) {
                try {
                    const response = await fetch(`/client-types/${id}`, {
                        method: 'DELETE',
                        headers: headers
                    });
                    const data = await response.json();

                    if (!response.ok) {
                        // Show Error (e.g. Clients are using it)
                        Swal.fire({ icon: 'error', title: 'Cannot Delete', text: data.message, confirmButtonColor: '#0f172a' });
                        return;
                    }

                    // Success
                    Swal.fire({ icon: 'success', title: 'Deleted!', text: data.message, confirmButtonColor: '#0f172a' });

                    // Remove Row Dynamically
                    document.getElementById(`type-row-${id}`).remove();

                } catch (error) {
                    Swal.fire({ icon: 'error', title: 'Error', text: 'Something went wrong.', confirmButtonColor: '#0f172a' });
                }
            }
        });
    }

    // --- HTML Generator for new Rows ---
    function generateRowHTML(type) {
        const escapedName = type.name.replace(/'/g, "\\'");
        return `
        <tr id="type-row-${type.id}" class="hover:bg-slate-50 transition-colors">
            <td class="px-6 py-4">
                <div class="flex items-center gap-3">
                    <div id="preview-color-${type.id}" class="w-6 h-6 rounded-full border-2 border-white shadow-md" style="background-color: ${type.color_code};"></div>
                    <span id="text-color-${type.id}" class="text-xs font-mono font-bold text-slate-400 bg-white border border-slate-200 px-2 py-1 rounded-md">${type.color_code}</span>
                </div>
            </td>
            <td class="px-6 py-4 font-bold text-slate-800 text-sm" id="text-name-${type.id}">${type.name}</td>
            <td class="px-6 py-4 text-right">
                <div class="flex justify-end gap-2">
                    <button type="button" onclick="openEditModal(${type.id}, '${escapedName}', '${type.color_code}')" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-orange-600 hover:bg-orange-50 hover:border-orange-200 transition-colors flex items-center justify-center">
                        <i class="bi bi-pencil-square"></i>
                    </button>
                    <button type="button" onclick="deleteType(${type.id})" class="w-8 h-8 rounded-lg bg-white border border-slate-200 text-slate-500 hover:text-red-600 hover:bg-red-50 hover:border-red-200 transition-colors flex items-center justify-center">
                        <i class="bi bi-trash3"></i>
                    </button>
                </div>
            </td>
        </tr>
        `;
    }

    function removeEmptyRow() {
        const emptyRow = document.getElementById('empty-row');
        if (emptyRow) emptyRow.remove();
    }
</script>
@endpush