<?php

namespace App\Http\Controllers;

use App\Models\ClientType;
use App\Models\Client;
use Illuminate\Http\Request;

class ClientTypeController extends Controller
{
    public function index()
    {
        $types = ClientType::orderBy('created_at', 'desc')->get();
        return view('client_types.index', compact('types'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|unique:client_types,name',
            'color_code' => 'required|string'
        ]);

        $type = ClientType::create($request->only('name', 'color_code'));

        return response()->json([
            'success' => true,
            'message' => 'Pin type added successfully!',
            'type' => $type
        ]);
    }

    public function update(Request $request, $id)
    {
        $type = ClientType::findOrFail($id);

        $request->validate([
            'name' => 'required|string|unique:client_types,name,' . $id,
            'color_code' => 'required|string'
        ]);

        $oldName = $type->name;
        $type->update($request->only('name', 'color_code'));

        // If the name was changed, update all existing clients attached to this type
        if ($oldName !== $request->name) {
            Client::where('client_type', $oldName)->update(['client_type' => $request->name]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Pin type updated successfully!',
            'type' => $type
        ]);
    }

    public function destroy($id)
    {
        $type = ClientType::findOrFail($id);

        // CHECK IF CLIENTS ARE USING THIS TYPE
        $clientCount = Client::where('client_type', $type->name)->count();

        if ($clientCount > 0) {
            return response()->json([
                'success' => false,
                'message' => "Cannot delete! There are {$clientCount} clients currently using the '{$type->name}' pin type. Please update them first."
            ], 400); // 400 Bad Request
        }

        $type->delete();

        return response()->json([
            'success' => true,
            'message' => 'Pin type deleted successfully!'
        ]);
    }
}
