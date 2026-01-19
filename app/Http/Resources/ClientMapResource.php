<?php

namespace App\Http\Resources;

use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

class ClientMapResource extends JsonResource
{
    public function toArray(Request $request): array
    {
        // Logic: Determine color/status server-side to keep frontend dumb
        $color = '#ef4444'; // Red
        $status = 'Low Value';

        if ($this->sales_amount >= 50000) {
            $color = '#10b981'; // Green
            $status = 'High Value';
        } elseif ($this->sales_amount >= 20000) {
            $color = '#f59e0b'; // Orange
            $status = 'Mid Value';
        }

        return [
            'id' => $this->id,
            'name' => $this->name,
            'city' => $this->city,
            'coords' => [(float)$this->latitude, (float)$this->longitude], // Leaflet expects floats
            'sales' => (float)$this->sales_amount,
            'sales_fmt' => '₱' . number_format($this->sales_amount, 2),
            'meta' => [
                'color' => $color,
                'status' => $status
            ]
        ];
    }
}
