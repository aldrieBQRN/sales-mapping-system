<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;


class MapController extends Controller
{
    public function index()
    {
        $totalClients = DB::table('clients')->count();
        $clientTypes = \App\Models\ClientType::all(); // Pass dynamic types to map
        return view('map', compact('totalClients', 'clientTypes'));
    }

    public function getLocations(Request $request)
    {
        $query = DB::table('clients')
            ->leftJoin('client_types', 'clients.client_type', '=', 'client_types.name')
            ->where('clients.status', 'active')
            ->select('clients.*', 'client_types.color_code');

        $clients = $query->get();

        return $clients->map(function ($client) {
            return [
                'id' => $client->id,
                'name' => $client->name,
                'type' => $client->client_type,
                'region' => $client->region,
                'city' => $client->city,
                'coords' => [(float)$client->latitude, (float)$client->longitude],
                'meta' => [
                    'color' => $client->color_code ?? '#94a3b8', // Dynamic Color
                    'status' => $client->status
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
