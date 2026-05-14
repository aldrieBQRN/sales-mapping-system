<?php

namespace App\Http\Controllers;

use App\Models\Client;
use App\Models\ClientType;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        $totalClients = Client::count();
        $activeClients = Client::where('status', 'active')->count();

        // Dynamically get types and their counts
        $clientTypes = ClientType::all();
        $typeStats = [];
        foreach ($clientTypes as $type) {
            $typeStats[] = [
                'name' => $type->name,
                'color' => $type->color_code,
                'count' => Client::where('client_type', $type->name)->count()
            ];
        }

        $recentClients = Client::leftJoin('client_types', 'clients.client_type', '=', 'client_types.name')
            ->select('clients.*', 'client_types.color_code as type_color')
            ->latest('clients.created_at')->take(5)->get();

        $mapClients = Client::leftJoin('client_types', 'clients.client_type', '=', 'client_types.name')
            ->select('clients.id', 'clients.name', 'clients.latitude', 'clients.longitude', 'clients.client_type', 'clients.status', 'clients.city', 'clients.region', 'client_types.color_code')
            ->where('clients.status', 'active')
            ->whereNotNull('clients.latitude')->whereNotNull('clients.longitude')
            ->get();

        return view('dashboard', compact('totalClients', 'activeClients', 'typeStats', 'recentClients', 'mapClients', 'clientTypes'));
    }
}
