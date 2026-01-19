<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ClientSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // 1. Wipe the table clean to ensure no duplicates
        DB::statement('SET FOREIGN_KEY_CHECKS=0;');
        DB::table('clients')->truncate();
        DB::statement('SET FOREIGN_KEY_CHECKS=1;');

        $clients = [
            /* ==========================================================
               DEPED CLIENTS (Red Remarks)
               ========================================================== */

            // --- LUZON: NCR ---
            ['name' => 'Manila City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Manila', 'latitude' => 14.5995, 'longitude' => 120.9842],
            ['name' => 'Quezon City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6760, 'longitude' => 121.0437],
            ['name' => 'Valenzuela City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Valenzuela', 'latitude' => 14.6946, 'longitude' => 120.9416],
            ['name' => 'Muntinlupa City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Muntinlupa', 'latitude' => 14.4081, 'longitude' => 121.0415],
            ['name' => 'Malabon City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Malabon', 'latitude' => 14.6648, 'longitude' => 120.9568],
            ['name' => 'Caloocan City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Caloocan', 'latitude' => 14.6565, 'longitude' => 120.9850],
            ['name' => 'Parañaque City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Parañaque', 'latitude' => 14.4793, 'longitude' => 121.0198],
            ['name' => 'Pasig City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Pasig', 'latitude' => 14.5764, 'longitude' => 121.0851],
            ['name' => 'Taguig City', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Taguig', 'latitude' => 14.5176, 'longitude' => 121.0509],
            ['name' => 'Mandaluyong City Schools Division Office (SDO)', 'client_type' => 'DepEd', 'region' => 'National Capital Region (NCR)', 'city' => 'Mandaluyong', 'latitude' => 14.5794, 'longitude' => 121.0359],

            // --- LUZON: CAR (Cordillera Administrative Region) ---
            ['name' => 'La Trinidad', 'client_type' => 'DepEd', 'region' => 'Cordillera Administrative Region (CAR)', 'city' => 'Benguet', 'latitude' => 16.4550, 'longitude' => 120.5894],
            ['name' => 'Baguio City (Deped Division)', 'client_type' => 'DepEd', 'region' => 'Cordillera Administrative Region (CAR)', 'city' => 'Benguet', 'latitude' => 16.4023, 'longitude' => 120.5960],
            ['name' => 'Tuba', 'client_type' => 'DepEd', 'region' => 'Cordillera Administrative Region (CAR)', 'city' => 'Benguet', 'latitude' => 16.3360, 'longitude' => 120.5543],

            // --- LUZON: REGION I (Ilocos Region) ---
            ['name' => 'Santo Tomas', 'client_type' => 'DepEd', 'region' => 'Region I (Ilocos Region)', 'city' => 'Pangasinan', 'latitude' => 15.8753, 'longitude' => 120.5750],
            ['name' => 'Manaoag', 'client_type' => 'DepEd', 'region' => 'Region I (Ilocos Region)', 'city' => 'Pangasinan', 'latitude' => 16.0433, 'longitude' => 120.4856],
            ['name' => 'San Nicolas', 'client_type' => 'DepEd', 'region' => 'Region I (Ilocos Region)', 'city' => 'Pangasinan', 'latitude' => 16.0683, 'longitude' => 120.7600],
            ['name' => 'San Fernando', 'client_type' => 'DepEd', 'region' => 'Region I (Ilocos Region)', 'city' => 'La Union', 'latitude' => 16.6160, 'longitude' => 120.3160],
            ['name' => 'San Juan', 'client_type' => 'DepEd', 'region' => 'Region I (Ilocos Region)', 'city' => 'La Union', 'latitude' => 16.6667, 'longitude' => 120.3392],
            ['name' => 'Dasay', 'client_type' => 'DepEd', 'region' => 'Region I (Ilocos Region)', 'city' => 'La Union', 'latitude' => 16.6400, 'longitude' => 120.3200],

            // --- LUZON: REGION II (Cagayan Valley) ---
            ['name' => 'Baggao', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Cagayan', 'latitude' => 17.8833, 'longitude' => 121.8667],
            ['name' => 'Ballesteros', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Cagayan', 'latitude' => 18.4167, 'longitude' => 121.5000],
            ['name' => 'Aparri', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Cagayan', 'latitude' => 18.3561, 'longitude' => 121.6406],
            ['name' => 'Gattaran', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Cagayan', 'latitude' => 18.0667, 'longitude' => 121.6667],
            ['name' => 'Tuguegarao City', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Cagayan', 'latitude' => 17.6132, 'longitude' => 121.7270],
            ['name' => 'Lal-lo', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Cagayan', 'latitude' => 18.1667, 'longitude' => 121.6667],
            ['name' => 'Santiago', 'client_type' => 'DepEd', 'region' => 'Region II (Cagayan Valley)', 'city' => 'Isabela', 'latitude' => 16.6833, 'longitude' => 121.5500],

            // --- LUZON: REGION III (Central Luzon) ---
            ['name' => 'Hermosa', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.8333, 'longitude' => 120.5000],
            ['name' => 'Bagac', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.6000, 'longitude' => 120.4000],
            ['name' => 'Morong', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.6833, 'longitude' => 120.2833],
            ['name' => 'Orani', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.8000, 'longitude' => 120.5333],
            ['name' => 'Dinalupihan', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.8667, 'longitude' => 120.4667],
            ['name' => 'Samal', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.7667, 'longitude' => 120.5333],
            ['name' => 'SDO BATAAN', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.6833, 'longitude' => 120.5333],
            ['name' => 'BALANGA BATAAN Schools Division Office (SDO)', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.6850, 'longitude' => 120.5400],
            ['name' => 'Malolos', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bulacan', 'latitude' => 14.8527, 'longitude' => 120.8160],
            ['name' => 'Obando', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bulacan', 'latitude' => 14.7167, 'longitude' => 120.9333],
            ['name' => 'Santa Maria', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bulacan', 'latitude' => 14.8167, 'longitude' => 120.9500],
            ['name' => 'San Jose Del Monte', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Bulacan', 'latitude' => 14.8167, 'longitude' => 121.0500],
            ['name' => 'Bacolor', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.0000, 'longitude' => 120.6500],
            ['name' => 'San Luis', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.0333, 'longitude' => 120.7833],
            ['name' => 'Candaba', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.1000, 'longitude' => 120.8333],
            ['name' => 'Mabalacat', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.2167, 'longitude' => 120.5833],
            ['name' => 'Apalit', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 14.9500, 'longitude' => 120.7667],
            ['name' => 'Magalang', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.2167, 'longitude' => 120.6667],
            ['name' => 'Bamban', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Tarlac', 'latitude' => 15.2833, 'longitude' => 120.5667],
            ['name' => 'Concepcion', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Tarlac', 'latitude' => 15.3667, 'longitude' => 120.6500],
            ['name' => 'Capas', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Tarlac', 'latitude' => 15.3333, 'longitude' => 120.5833],
            ['name' => 'Santa Rosa', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Nueva Ecija', 'latitude' => 15.4167, 'longitude' => 120.9333],
            ['name' => 'Pantabangan', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Nueva Ecija', 'latitude' => 15.8167, 'longitude' => 121.1500],
            ['name' => 'Talugtug', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Nueva Ecija', 'latitude' => 15.7667, 'longitude' => 120.8167],
            ['name' => 'Olongapo', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Zambales', 'latitude' => 14.8333, 'longitude' => 120.2833],
            ['name' => 'Iba', 'client_type' => 'DepEd', 'region' => 'Region III (Central Luzon)', 'city' => 'Zambales', 'latitude' => 15.3333, 'longitude' => 119.9833],

            // --- LUZON: REGION IV-A (CALABARZON) ---
            ['name' => 'Trece Martires', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.2833, 'longitude' => 120.8667],
            ['name' => 'Bacoor', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.4667, 'longitude' => 120.9667],
            ['name' => 'Maragondon', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.2667, 'longitude' => 120.7333],
            ['name' => 'Magallanes', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.1833, 'longitude' => 120.7500],
            ['name' => 'Dasmariñas', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.3333, 'longitude' => 120.9333],
            ['name' => 'Cavite City Schools Division Office (SDO)', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.4833, 'longitude' => 120.9000],
            ['name' => 'General Trias', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.3833, 'longitude' => 120.8833],
            ['name' => 'Tanza', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Cavite', 'latitude' => 14.4000, 'longitude' => 120.8500],
            ['name' => 'Majayjay', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.1167, 'longitude' => 121.4667],
            ['name' => 'Calamba', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.2167, 'longitude' => 121.1667],
            ['name' => 'Pakil', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.3833, 'longitude' => 121.4833],
            ['name' => 'San Miguel', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.1500, 'longitude' => 121.3000],
            ['name' => 'Santa Rosa', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.3167, 'longitude' => 121.1167],
            ['name' => 'Nasugbu', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 14.0667, 'longitude' => 120.6333],
            ['name' => 'Calaca', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.9333, 'longitude' => 120.8167],
            ['name' => 'Bauan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8000, 'longitude' => 121.0000],
            ['name' => 'San Jose', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8833, 'longitude' => 121.1000],
            ['name' => 'San Juan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8333, 'longitude' => 121.4000],
            ['name' => 'Lobo', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.6500, 'longitude' => 121.2167],
            ['name' => 'Cuenca', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.9000, 'longitude' => 121.0500],
            ['name' => 'Balayan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.9333, 'longitude' => 120.7333],
            ['name' => 'Batangas City', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.7500, 'longitude' => 121.0500],
            ['name' => 'Lipa City', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.9333, 'longitude' => 121.1667],
            ['name' => 'Schools Division Office (SDO) Batangas Province', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.7550, 'longitude' => 121.0600],
            ['name' => 'Lian', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 14.0333, 'longitude' => 120.6500],
            ['name' => 'Calatagan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8333, 'longitude' => 120.6333],
            ['name' => 'San Nicolas', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.9333, 'longitude' => 120.9500],
            ['name' => 'Taysan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8000, 'longitude' => 121.2000],
            ['name' => 'Tingloy', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.6667, 'longitude' => 120.8667],
            ['name' => 'Rosario', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8500, 'longitude' => 121.2000],
            ['name' => 'Sto. Tomas', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 14.1000, 'longitude' => 121.1667],
            ['name' => 'San Pascual', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8000, 'longitude' => 121.0333],
            ['name' => 'Schools Division Office (SDO) BATANGAS SAN JUAN EAST SUB OFFICE', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8400, 'longitude' => 121.4100],
            ['name' => 'San Luis', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas', 'latitude' => 13.8667, 'longitude' => 120.9167],
            ['name' => 'Teresa', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5667, 'longitude' => 121.2167],
            ['name' => 'Antipolo City', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5833, 'longitude' => 121.1667],
            ['name' => 'Taytay', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5667, 'longitude' => 121.1333],
            ['name' => 'Baras', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5333, 'longitude' => 121.2667],
            ['name' => 'Angono', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5333, 'longitude' => 121.1500],
            ['name' => 'San Mateo', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.7000, 'longitude' => 121.1167],
            ['name' => 'Cainta', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5833, 'longitude' => 121.1167],
            ['name' => 'Pililia', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.4833, 'longitude' => 121.3000],
            ['name' => 'Schools Division Office (SDO) ANTIPOLO', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.5900, 'longitude' => 121.1700],
            ['name' => 'Binangonan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.4667, 'longitude' => 121.1833],
            ['name' => 'Tagkawayan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 13.9667, 'longitude' => 122.5333],
            ['name' => 'Tayabas', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 14.0333, 'longitude' => 121.6000],
            ['name' => 'Lucena', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 13.9333, 'longitude' => 121.6167],
            ['name' => 'Atimonan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 14.0000, 'longitude' => 121.9167],
            ['name' => 'General Luna', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 13.6833, 'longitude' => 122.1667],
            ['name' => 'Candelaria', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 13.9333, 'longitude' => 121.4333],
            ['name' => 'Guinayangan', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 13.9000, 'longitude' => 122.4667],
            ['name' => 'Lucban', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 14.1167, 'longitude' => 121.5500],
            ['name' => 'DEPED DIVISION QUEZON PROVINCE', 'client_type' => 'DepEd', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Quezon Province', 'latitude' => 13.9667, 'longitude' => 121.6833],

            // --- LUZON: REGION IV-B (MIMAROPA) ---
            ['name' => 'Occidental Mindoro', 'client_type' => 'DepEd', 'region' => 'Region IV-B (MIMAROPA)', 'city' => 'Occidental Mindoro', 'latitude' => 13.2500, 'longitude' => 120.6000],
            ['name' => 'Puerto Princesa Palawan', 'client_type' => 'DepEd', 'region' => 'Region IV-B (MIMAROPA)', 'city' => 'Palawan', 'latitude' => 9.7392, 'longitude' => 118.7833],

            // --- LUZON: REGION V (Bicol Region) ---
            ['name' => 'Polangui', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Albay', 'latitude' => 13.3000, 'longitude' => 123.4833],
            ['name' => 'Guinobatan', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Albay', 'latitude' => 13.1833, 'longitude' => 123.6000],
            ['name' => 'Camaligan', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.6167, 'longitude' => 123.1667],
            ['name' => 'Naga City', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.6167, 'longitude' => 123.1833],
            ['name' => 'Libmanan', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.7000, 'longitude' => 123.0667],
            ['name' => 'Del Gallego', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.9000, 'longitude' => 122.7667],
            ['name' => 'Pamplona', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.6000, 'longitude' => 123.0833],
            ['name' => 'Ragay', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.8167, 'longitude' => 122.7833],
            ['name' => 'Sipocot', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.7667, 'longitude' => 122.9833],
            ['name' => 'Bicol', 'client_type' => 'DepEd', 'region' => 'Region V (Bicol Region)', 'city' => 'Bicol', 'latitude' => 13.1333, 'longitude' => 123.7333],

            // --- VISAYAS: REGION VI (Western Visayas) ---
            ['name' => 'Iloilo City', 'client_type' => 'DepEd', 'region' => 'Region VI (Western Visayas)', 'city' => 'Iloilo', 'latitude' => 10.7202, 'longitude' => 122.5621],

            // --- VISAYAS: REGION VII (Central Visayas) ---
            ['name' => 'Lapulapu', 'client_type' => 'DepEd', 'region' => 'Region VII (Central Visayas)', 'city' => 'Cebu', 'latitude' => 10.3103, 'longitude' => 123.9494],
            ['name' => 'CEBU CITY Schools Division Office (SDO)', 'client_type' => 'DepEd', 'region' => 'Region VII (Central Visayas)', 'city' => 'Cebu', 'latitude' => 10.3157, 'longitude' => 123.8854],

            // --- VISAYAS: REGION VIII (Eastern Visayas) ---
            ['name' => 'Borongan City', 'client_type' => 'DepEd', 'region' => 'Region VIII (Eastern Visayas)', 'city' => 'Eastern Samar', 'latitude' => 11.6000, 'longitude' => 125.4333],
            ['name' => 'Oras Eastern Samar', 'client_type' => 'DepEd', 'region' => 'Region VIII (Eastern Visayas)', 'city' => 'Eastern Samar', 'latitude' => 12.1333, 'longitude' => 125.4167],
            ['name' => 'Tacloban City', 'client_type' => 'DepEd', 'region' => 'Region VIII (Eastern Visayas)', 'city' => 'Leyte', 'latitude' => 11.2433, 'longitude' => 125.0047],
            ['name' => 'Catbalogan City', 'client_type' => 'DepEd', 'region' => 'Region VIII (Eastern Visayas)', 'city' => 'Samar', 'latitude' => 11.7833, 'longitude' => 124.8833],

            // --- MINDANAO: REGION XI (Davao Region) ---
            ['name' => 'Davao Oriental', 'client_type' => 'DepEd', 'region' => 'Region XI (Davao Region)', 'city' => 'Davao Oriental', 'latitude' => 6.9500, 'longitude' => 126.2167],


            /* ==========================================================
               GOVERNMENT CLIENTS (Blue Remarks)
               ========================================================== */

            // --- LUZON: NCR ---
            ['name' => 'Bureau Of Correctional Officer Association (BOCOA)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Muntinlupa', 'latitude' => 14.3917, 'longitude' => 121.0333],
            ['name' => 'Bureau Of Fire Protection - Civilian Employee Association (BFPCEA)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6400, 'longitude' => 121.0500],
            ['name' => 'Bureau Of Soils And Water Management Employees Association (BSWMEA)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6450, 'longitude' => 121.0520],
            ['name' => 'Department of Environment and Natural Resources (DENR)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6480, 'longitude' => 121.0490],
            ['name' => 'Presidential Commission for the Urban Poor (PCUP)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6520, 'longitude' => 121.0450],
            ['name' => 'Public-Private Partnership (PPP)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6470, 'longitude' => 121.0530],
            ['name' => 'Philippine Statistical Research and Training Institute (PSRTI)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Quezon City', 'latitude' => 14.6420, 'longitude' => 121.0480],
            ['name' => 'Intramuros Administration Employees Association (INTRADEA)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Manila', 'latitude' => 14.5900, 'longitude' => 120.9800],
            ['name' => 'Philippine Coast Guard (PCG)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Manila', 'latitude' => 14.5850, 'longitude' => 120.9700],
            ['name' => 'National Parks Development Committee (NPDC)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Manila', 'latitude' => 14.5820, 'longitude' => 120.9780],
            ['name' => 'Philippine Racing Commission (PRC)', 'client_type' => 'Government', 'region' => 'National Capital Region (NCR)', 'city' => 'Makati', 'latitude' => 14.5650, 'longitude' => 121.0200],

            // --- LUZON: CAR ---
            ['name' => 'Department of Migrant Workers (DOMW)', 'client_type' => 'Government', 'region' => 'Cordillera Administrative Region (CAR)', 'city' => 'Baguio', 'latitude' => 16.4023, 'longitude' => 120.5960],
            ['name' => 'Department of Budget and Management (DBM)', 'client_type' => 'Government', 'region' => 'Cordillera Administrative Region (CAR)', 'city' => 'Baguio', 'latitude' => 16.4100, 'longitude' => 120.6000],
            ['name' => 'Technical Education and Skills Development Authority (TESDA)', 'client_type' => 'Government', 'region' => 'Cordillera Administrative Region (CAR)', 'city' => 'Baguio', 'latitude' => 16.3950, 'longitude' => 120.5900],

            // --- LUZON: REGION I ---
            ['name' => 'Municipality of Bani', 'client_type' => 'Government', 'region' => 'Region I (Ilocos Region)', 'city' => 'Pangasinan', 'latitude' => 16.1833, 'longitude' => 119.8667],
            ['name' => 'Department of Environment and Natural Resources (DENR)', 'client_type' => 'Government', 'region' => 'Region I (Ilocos Region)', 'city' => 'La Union', 'latitude' => 16.6160, 'longitude' => 120.3160],
            ['name' => 'Municipality of Bauang La Union', 'client_type' => 'Government', 'region' => 'Region I (Ilocos Region)', 'city' => 'La Union', 'latitude' => 16.5333, 'longitude' => 120.3167],
            ['name' => 'Technical Education and Skills Development Authority (TESDA) La Union', 'client_type' => 'Government', 'region' => 'Region I (Ilocos Region)', 'city' => 'La Union', 'latitude' => 16.6000, 'longitude' => 120.3200],
            ['name' => 'Department of Migrant Workers (DOMW)', 'client_type' => 'Government', 'region' => 'Region I (Ilocos Region)', 'city' => 'Ilocos', 'latitude' => 18.1960, 'longitude' => 120.5927],

            // --- LUZON: REGION III ---
            ['name' => 'City of San Fernando', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.0286, 'longitude' => 120.6894],
            ['name' => 'Department of Environment and Natural Resources (DENR) San Fernando', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.0350, 'longitude' => 120.6900],
            ['name' => 'Pag-IBIG Fund / Reliable Labor Services', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Pampanga', 'latitude' => 15.0300, 'longitude' => 120.6800],
            ['name' => 'Department of Environment and Natural Resources (DENR) Penro Bataan', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.6833, 'longitude' => 120.5333],
            ['name' => 'City of Dinalupihan Bataan', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Bataan', 'latitude' => 14.8667, 'longitude' => 120.4667],
            ['name' => 'Department of Environment and Natural Resources (DENR) Zambales', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Zambales', 'latitude' => 15.3333, 'longitude' => 119.9833],
            ['name' => 'District of Subic', 'client_type' => 'Government', 'region' => 'Region III (Central Luzon)', 'city' => 'Zambales', 'latitude' => 14.8833, 'longitude' => 120.2333],

            // --- LUZON: REGION IV-A ---
            ['name' => 'Department of Migrant Workers (DOMW) - Laguna Calamba', 'client_type' => 'Government', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.2167, 'longitude' => 121.1667],
            ['name' => 'Municipality of Bay Laguna', 'client_type' => 'Government', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Laguna', 'latitude' => 14.1833, 'longitude' => 121.2833],
            ['name' => 'Maritime Industry Authority', 'client_type' => 'Government', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Batangas City', 'latitude' => 13.7500, 'longitude' => 121.0500],
            ['name' => 'Municipality of Pililia Rizal', 'client_type' => 'Government', 'region' => 'Region IV-A (CALABARZON)', 'city' => 'Rizal', 'latitude' => 14.4833, 'longitude' => 121.3000],

            // --- LUZON: REGION IV-B ---
            ['name' => 'Kalayaan Palawan', 'client_type' => 'Government', 'region' => 'Region IV-B (MIMAROPA)', 'city' => 'Palawan', 'latitude' => 11.0500, 'longitude' => 114.2833],

            // --- LUZON: REGION V ---
            ['name' => 'Department of Agrarian Reform Employees Association (DAREA)', 'client_type' => 'Government', 'region' => 'Region V (Bicol Region)', 'city' => 'Sorsogon', 'latitude' => 12.9667, 'longitude' => 124.0000],
            ['name' => 'Department of Migrant Workers (DOMW)', 'client_type' => 'Government', 'region' => 'Region V (Bicol Region)', 'city' => 'Albay', 'latitude' => 13.1333, 'longitude' => 123.7333],
            ['name' => 'Malinao Albay (Treatment & Rehabilitation)', 'client_type' => 'Government', 'region' => 'Region V (Bicol Region)', 'city' => 'Albay', 'latitude' => 13.3500, 'longitude' => 123.7000],
            ['name' => 'Department of Health (DOH)', 'client_type' => 'Government', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.6000, 'longitude' => 123.2000],
            ['name' => 'Local Government Unit (LGU) of Sipocot', 'client_type' => 'Government', 'region' => 'Region V (Bicol Region)', 'city' => 'Camarines Sur', 'latitude' => 13.7667, 'longitude' => 122.9833],

            // --- VISAYAS: REGION VII ---
            ['name' => 'Department of Migrant Workers (DOMW)', 'client_type' => 'Government', 'region' => 'Region VII (Central Visayas)', 'city' => 'Cebu', 'latitude' => 10.3157, 'longitude' => 123.8854],

            // --- VISAYAS: REGION VIII ---
            ['name' => 'Department of Budget and Management (DBM) - Marasbas', 'client_type' => 'Government', 'region' => 'Region VIII (Eastern Visayas)', 'city' => 'Leyte', 'latitude' => 11.2000, 'longitude' => 125.0200],
            ['name' => 'Department of Migrant Workers (DOMW)', 'client_type' => 'Government', 'region' => 'Region VIII (Eastern Visayas)', 'city' => 'Leyte', 'latitude' => 11.2433, 'longitude' => 125.0047],

            // --- MINDANAO: REGION IX ---
            ['name' => 'Department of Migrant Workers (DOMW)', 'client_type' => 'Government', 'region' => 'Region IX (Zamboanga Peninsula)', 'city' => 'Zamboanga', 'latitude' => 6.9214, 'longitude' => 122.0790],
        ];

        foreach ($clients as $client) {
            DB::table('clients')->insert([
                'name' => $client['name'],
                'client_type' => $client['client_type'], // DepEd or Government
                'region' => $client['region'],
                'city' => $client['city'],
                'latitude' => $client['latitude'],
                'longitude' => $client['longitude'],
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}
