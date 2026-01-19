<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use App\Http\Resources\ClientMapResource;

class MapController extends Controller
{
    public function index()
    {
        // We only need to count the clients now
        $totalClients = DB::table('clients')->count();

        // Remove 'totalSales' from the compact() list
        return view('map', compact('totalClients'));
    }
    // app/Http/Controllers/MapController.php

    public function getLocations(Request $request)
    {
        $query = DB::table('clients')
            ->where('status', 'active')
            ->whereIn('client_type', ['DepEd', 'Government']);

        $clients = $query->get();

        return $clients->map(function ($client) {
            $color = ($client->client_type === 'DepEd') ? '#dc2626' : '#2563eb';

            return [
                'id' => $client->id,
                'name' => $client->name,
                'type' => $client->client_type,
                'region' => $client->region,
                'city' => $client->city,
                'coords' => [(float)$client->latitude, (float)$client->longitude],
                'meta' => [
                    'color' => $color,
                    'status' => $client->client_type
                ]
            ];
        });
    }

    // Simple Admin Methods
    public function create()
    {
        return view('create_client');
    }

    public function store(Request $request)
    {
        // Remove validation for sales_amount
        $request->validate([
            'name' => 'required',
            'city' => 'required',
            // 'sales_amount' => 'required|numeric', // DELETE THIS LINE
            'latitude' => 'required|numeric',
            'longitude' => 'required|numeric',
            'client_type' => 'required'
        ]);

        DB::table('clients')->insert([
            'name' => $request->name,
            'city' => $request->city,
            'client_type' => $request->client_type,
            'region' => $request->region, // Ensure region is saved
            'latitude' => $request->latitude,
            'longitude' => $request->longitude,
            // 'sales_amount' => $request->sales_amount, // DELETE THIS LINE
            'status' => 'active',
            'created_at' => now(),
            'updated_at' => now()
        ]);

        return redirect()->back(); // or return json response
    }
}
