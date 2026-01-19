<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;
use Barryvdh\DomPDF\Facade\Pdf;

class ClientController extends Controller
{
    // Don't forget to import Request at the top if it's missing


    public function index(Request $request)
    {
        $query = Client::latest();

        // 1. Text Search (Name or City)
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%");
            });
        }

        // 2. Category Filter (Exact Match)
        if ($request->filled('category')) {
            $query->where('client_type', $request->category);
        }

        // 3. Region Filter (Exact Match)
        if ($request->filled('region')) {
            $query->where('region', $request->region);
        }

        // Append all current query parameters (search, category, region) to pagination links
        $clients = $query->paginate(10)->withQueryString();

        return view('clients.index', compact('clients'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'client_type' => 'required|string', // Changed to match your DB
            'region' => 'required|string',
            'city' => 'required|string',
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
        ]);

        Client::create($request->all());

        return redirect()->back()->with('success', 'Client added successfully!');
    }

    public function destroy($id)
    {
        Client::destroy($id);
        return redirect()->back()->with('success', 'Client removed.');
    }

    // This feeds your Map
    public function getLocations()
    {
        $clients = Client::where('status', 'active')->get(); // Only get active clients

        // Transform data so your existing map.blade.php understands it
        $data = $clients->map(function ($c) {
            return [
                'name' => $c->name,
                'type' => $c->client_type, // MAPS DB 'client_type' TO JS 'type'
                'city' => $c->city,
                'region' => $c->region,
                'coords' => [$c->latitude, $c->longitude]
            ];
        });

        return response()->json($data);
    }

    // Add this method inside your ClientController class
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

    // Add this method inside your ClientController class
    public function locations()
    {
        // Returns JSON data for the map pins
        return response()->json(\App\Models\Client::all());
    }

    public function exportPdf(Request $request)
    {
        $query = Client::query();

        // 1. Apply Filters (Same as Index/CSV)
        if ($request->has('search') && $request->search != '') {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('city', 'like', "%{$search}%")
                    ->orWhere('region', 'like', "%{$search}%");
            });
        }

        if ($request->has('category') && $request->category != '') {
            $query->where('client_type', $request->category);
        }

        if ($request->has('region') && $request->region != '') {
            $query->where('region', $request->region);
        }

        $clients = $query->orderBy('name', 'asc')->get();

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
