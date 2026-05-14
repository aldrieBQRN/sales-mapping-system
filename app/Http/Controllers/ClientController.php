<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientType;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ClientController extends Controller
{
    public function index(Request $request)
    {
        // Join client_types to dynamically fetch the custom color_code
        $query = Client::leftJoin('client_types', 'clients.client_type', '=', 'client_types.name')
            ->select('clients.*', 'client_types.color_code as type_color')
            ->latest('clients.created_at');

        // 1. Text Search (Name or City)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('clients.name', 'like', "%{$search}%")
                    ->orWhere('clients.city', 'like', "%{$search}%");
            });
        }

        // 2. Category Filter (Exact Match)
        if ($request->filled('category')) {
            $query->where('clients.client_type', $request->category);
        }

        // 3. Region Filter (Exact Match)
        if ($request->filled('region')) {
            $query->where('clients.region', $request->region);
        }

        // Append all current query parameters (search, category, region) to pagination links
        $clients = $query->paginate(10)->withQueryString();

        // Fetch types for the dropdown filter
        $clientTypes = ClientType::orderBy('name', 'asc')->get();

        return view('clients.index', compact('clients', 'clientTypes'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'client_type' => 'required|string',
            'region' => 'required|string',
            'city' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Client::create($request->all());

        return redirect()->back()->with('success', 'Client added successfully!');
    }

    public function update(Request $request, $id)
    {
        $client = Client::findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'client_type' => 'required|string',
            'region' => 'required|string',
            'city' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        $client->update($request->all());

        return redirect()->back()->with('success', 'Client details updated successfully!');
    }

    public function destroy($id)
    {
        Client::destroy($id);
        return redirect()->back()->with('success', 'Client removed.');
    }

    // This feeds your Map
    public function getLocations()
    {
        $clients = Client::where('status', 'active')->get();

        $data = $clients->map(function ($c) {
            return [
                'name' => $c->name,
                'type' => $c->client_type,
                'city' => $c->city,
                'region' => $c->region,
                'coords' => [$c->latitude, $c->longitude]
            ];
        });

        return response()->json($data);
    }

    public function locations()
    {
        return response()->json(\App\Models\Client::all());
    }

    public function exportPdf(Request $request)
    {
        // Join client_types so the PDF gets the dynamic colors too!
        $query = Client::leftJoin('client_types', 'clients.client_type', '=', 'client_types.name')
            ->select('clients.*', 'client_types.color_code as type_color');

        // 1. Apply Filters
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('clients.name', 'like', "%{$search}%")
                    ->orWhere('clients.city', 'like', "%{$search}%")
                    ->orWhere('clients.region', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('clients.client_type', $request->category);
        }

        if ($request->has('region') && $request->region != '') {
            $query->where('clients.region', $request->region);
        }

        $clients = $query->orderBy('clients.name', 'asc')->get();

        // 2. Generate PDF
        $pdf = Pdf::loadView('clients.pdf', [
            'clients' => $clients,
            'generated_at' => now()->format('F j, Y, g:i a'),
            'filter_category' => $request->category ?? 'All',
            'filter_region' => $request->region ?? 'All',
        ]);

        // 3. Download
        return $pdf->download('SalesMapping_Clients_' . date('Ymd_Hi') . '.pdf');
    }
}
