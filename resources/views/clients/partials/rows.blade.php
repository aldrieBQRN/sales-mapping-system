@forelse($clients as $client)
    @php
        // Fallback to slate gray if the type color is missing/deleted
        $pinColor = $client->type_color ?? '#64748b';
    @endphp

    {{-- Card View (Visible < LG) --}}
    <tr class="block lg:hidden bg-white rounded-xl shadow-sm border border-slate-200 hover:shadow-md transition-shadow mb-4 last:mb-0">
        <td class="block p-0 w-full">
            <div class="p-4 flex items-start justify-between border-b border-slate-50 gap-3">
                <div class="flex items-start gap-3 overflow-hidden">
                    <div class="w-10 h-10 shrink-0 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 font-bold border border-orange-100 mt-1">
                        {{ substr($client->name, 0, 1) }}
                    </div>
                    <div class="min-w-0">
                        <div class="font-bold text-slate-800 text-sm break-words leading-tight">{{ $client->name }}</div>
                        <div class="text-[10px] text-slate-400 font-mono uppercase tracking-wide mt-0.5">ID: #{{ $client->id }}</div>
                    </div>
                </div>
                <span class="shrink-0 px-2 py-1 rounded-md text-[10px] font-bold uppercase tracking-wider mt-1 {{ strtolower($client->status) == 'active' ? 'bg-green-50 text-green-600' : 'bg-slate-100 text-slate-500' }}">
                    {{ ucfirst($client->status) }}
                </span>
            </div>

            <div class="p-4 grid grid-cols-2 gap-4">
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Category</span>
                    <span class="inline-block px-2 py-1 rounded text-xs font-semibold border"
                          style="background-color: {{ $pinColor }}15; color: {{ $pinColor }}; border-color: {{ $pinColor }}40;">
                        {{ $client->client_type }}
                    </span>
                </div>
                <div>
                    <span class="text-[10px] font-bold text-slate-400 uppercase block mb-1">Location</span>
                    <div class="text-xs font-semibold text-slate-700 break-words">{{ $client->city }}</div>
                    <div class="text-[10px] text-slate-500 break-words">{{ $client->region }}</div>
                </div>
            </div>

            <div class="bg-slate-50 p-3 flex justify-end gap-3 border-t border-slate-100 rounded-b-xl">
                <button onclick="openEditModal({{ json_encode($client) }})" class="flex-1 flex items-center justify-center gap-2 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 text-xs font-bold hover:border-orange-200 hover:text-orange-600 transition-colors">
                    <i class="bi bi-pencil-square"></i> Edit
                </button>
                <form id="delete-form-{{ $client->id }}" action="{{ route('clients.destroy', $client->id) }}" method="POST" class="flex-1">
                    @csrf @method('DELETE')
                    <button type="button" onclick="confirmDelete({{ $client->id }})" class="w-full flex items-center justify-center gap-2 py-2.5 rounded-lg border border-slate-200 bg-white text-slate-600 text-xs font-bold hover:border-red-200 hover:text-red-600 transition-colors">
                        <i class="bi bi-trash3"></i> Delete
                    </button>
                </form>
            </div>
        </td>
    </tr>

    {{-- Table Row View (Visible >= LG) --}}
    <tr class="hidden lg:table-row hover:bg-orange-50/50 transition-colors border-b border-slate-100 last:border-0 group">
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center gap-3">
                <div class="w-9 h-9 shrink-0 rounded-lg bg-orange-50 flex items-center justify-center text-orange-600 font-bold border border-orange-100 text-xs">
                    {{ substr($client->name, 0, 1) }}
                </div>
                <div class="min-w-0 max-w-[150px] lg:max-w-xs">
                    <div class="font-bold text-slate-800 text-sm truncate" title="{{ $client->name }}">{{ $client->name }}</div>
                    <div class="text-[10px] text-slate-400 font-mono">#{{ $client->id }}</div>
                </div>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <span class="px-2.5 py-1 rounded-md text-xs font-bold border"
                  style="background-color: {{ $pinColor }}15; color: {{ $pinColor }}; border-color: {{ $pinColor }}40;">
                {{ $client->client_type }}
            </span>
        </td>
        <td class="px-6 py-4">
            <div class="flex flex-col max-w-[150px] lg:max-w-[200px]">
                <span class="text-sm font-semibold text-slate-700 truncate" title="{{ $client->city }}">{{ $client->city }}</span>
                <span class="text-[10px] text-slate-500 truncate" title="{{ $client->region }}">{{ $client->region }}</span>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap">
            <div class="flex items-center gap-2">
                <span class="w-1.5 h-1.5 rounded-full {{ strtolower($client->status) == 'active' ? 'bg-green-500' : 'bg-slate-300' }}"></span>
                <span class="text-xs font-bold {{ strtolower($client->status) == 'active' ? 'text-green-600' : 'text-slate-500' }}">
                    {{ ucfirst($client->status) }}
                </span>
            </div>
        </td>
        <td class="px-6 py-4 whitespace-nowrap text-right">
            <div class="flex justify-end gap-2">
                <button onclick="openEditModal({{ json_encode($client) }})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-orange-600 hover:border-orange-200 hover:bg-orange-50 transition-colors">
                    <i class="bi bi-pencil-square"></i>
                </button>
                <form id="delete-form-{{ $client->id }}" action="{{ route('clients.destroy', $client->id) }}" method="POST">
                    @csrf @method('DELETE')
                    <button type="button" onclick="confirmDelete({{ $client->id }})" class="w-8 h-8 flex items-center justify-center rounded-lg border border-slate-200 bg-white text-slate-500 hover:text-red-600 hover:border-red-200 hover:bg-red-50 transition-colors">
                        <i class="bi bi-trash3"></i>
                    </button>
                </form>
            </div>
        </td>
    </tr>
@empty
    <tr class="lg:table-row block w-full">
        <td colspan="5" class="block lg:table-cell w-full p-0 lg:p-12">
            <div class="flex flex-col items-center justify-center py-12 text-center">
                <div class="w-16 h-16 bg-slate-100 rounded-full flex items-center justify-center mb-4">
                    <i class="bi bi-search text-2xl text-slate-400"></i>
                </div>
                <h6 class="text-sm font-bold text-slate-700">No clients found</h6>
                <p class="text-xs text-slate-400 mt-1">Try adjusting your filters or add a new client.</p>
            </div>
        </td>
    </tr>
@endforelse