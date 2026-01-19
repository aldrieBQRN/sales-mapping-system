<?php

namespace App\Http\Controllers;

use App\Models\Client;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index()
    {
        // 1. Fetch Key Metrics (These stay global so you see accurate stats)
        $totalClients = Client::count();
        $activeClients = Client::where('status', 'active')->count();
        $depedCount = Client::where('client_type', 'DepEd')->count();
        $govCount = Client::where('client_type', 'Government')->count();

        // 2. Fetch Recent 5 Clients
        $recentClients = Client::latest()->take(5)->get();

        // 3. Fetch Map Data (FILTERED: Active Only)
        $mapClients = Client::select('id', 'name', 'latitude', 'longitude', 'client_type', 'status', 'city', 'region')
            ->where('status', 'active') // <--- ADDED THIS LINE
            ->whereNotNull('latitude')
            ->whereNotNull('longitude')
            ->get();

        return view('dashboard', compact(
            'totalClients',
            'activeClients',
            'depedCount',
            'govCount',
            'recentClients',
            'mapClients'
        ));
    }
}
