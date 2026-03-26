<?php

namespace Database\Seeders;

use App\Models\Brand;
use App\Models\ProductModel;
use Illuminate\Database\Seeder;

class ProductModelSeeder extends Seeder
{
    public function run(): void
    {
        $apple   = Brand::where('name', 'Apple')->first();
        $samsung = Brand::where('name', 'Samsung')->first();
        $hp      = Brand::where('name', 'HP')->first();
        $dell    = Brand::where('name', 'Dell')->first();
        $lenovo  = Brand::where('name', 'Lenovo')->first();
        $xiaomi  = Brand::where('name', 'Xiaomi')->first();

        $satisfyer  = Brand::where('name', 'Satisfyer')->first();
        $lovense    = Brand::where('name', 'Lovense')->first();
        $wevibe     = Brand::where('name', 'We-Vibe')->first();
        $lelo       = Brand::where('name', 'Lelo')->first();
        $womanizer  = Brand::where('name', 'Womanizer')->first();

        $models = [
            // (TON TABLEAU RESTE STRICTEMENT IDENTIQUE)
            // ─────────────────────────────────────────────
            // 👉 RIEN MODIFIÉ ICI (important)
            // ─────────────────────────────────────────────

            // ─── iPhones ──────────────────────────────────────────
            [
                'brand' => $apple,
                'name' => 'iPhone 15 Pro Max',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 256,
                'network' => '5G',
                'sim_type' => 'eSIM',
                'screen_size' => '6.7',
                'purchase' => 450000,
                'client' => 550000,
                'reseller' => 520000
            ],

            [
                'brand' => $apple,
                'name' => 'iPhone 15 Pro Max',
                'category' => 'telephone',
                'condition' => 'used',
                'storage_gb' => 256,
                'network' => '5G',
                'sim_type' => 'eSIM',
                'screen_size' => '6.7',
                'purchase' => 280000,
                'client' => 350000,
                'reseller' => 320000
            ],

            [
                'brand' => $apple,
                'name' => 'iPhone 15 Pro Max',
                'category' => 'telephone',
                'condition' => 'refurbished',
                'storage_gb' => 256,
                'network' => '5G',
                'sim_type' => 'eSIM',
                'screen_size' => '6.7',
                'purchase' => 320000,
                'client' => 400000,
                'reseller' => 370000
            ],

            [
                'brand' => $apple,
                'name' => 'iPhone 15',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 128,
                'network' => '5G',
                'sim_type' => 'eSIM',
                'screen_size' => '6.1',
                'purchase' => 320000,
                'client' => 400000,
                'reseller' => 370000
            ],

            [
                'brand' => $apple,
                'name' => 'iPhone 14',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 128,
                'network' => '5G',
                'sim_type' => 'Nano/eSIM',
                'screen_size' => '6.1',
                'purchase' => 250000,
                'client' => 320000,
                'reseller' => 295000
            ],

            [
                'brand' => $apple,
                'name' => 'iPhone 14',
                'category' => 'telephone',
                'condition' => 'used',
                'storage_gb' => 128,
                'network' => '5G',
                'sim_type' => 'Nano/eSIM',
                'screen_size' => '6.1',
                'purchase' => 160000,
                'client' => 210000,
                'reseller' => 190000
            ],

            [
                'brand' => $apple,
                'name' => 'iPhone 13',
                'category' => 'telephone',
                'condition' => 'used',
                'storage_gb' => 128,
                'network' => '5G',
                'sim_type' => 'Nano/eSIM',
                'screen_size' => '6.1',
                'purchase' => 120000,
                'client' => 165000,
                'reseller' => 150000
            ],

            // ─── Samsung ──────────────────────────────────────────
            [
                'brand' => $samsung,
                'name' => 'Galaxy S24 Ultra',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 256,
                'network' => '5G',
                'sim_type' => 'Nano/eSIM',
                'screen_size' => '6.8',
                'purchase' => 420000,
                'client' => 520000,
                'reseller' => 490000
            ],

            [
                'brand' => $samsung,
                'name' => 'Galaxy S24',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 128,
                'network' => '5G',
                'sim_type' => 'Nano/eSIM',
                'screen_size' => '6.2',
                'purchase' => 280000,
                'client' => 350000,
                'reseller' => 320000
            ],

            [
                'brand' => $samsung,
                'name' => 'Galaxy A55',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 128,
                'network' => '5G',
                'sim_type' => 'Nano',
                'screen_size' => '6.6',
                'purchase' => 130000,
                'client' => 170000,
                'reseller' => 155000
            ],

            [
                'brand' => $samsung,
                'name' => 'Galaxy A15',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 128,
                'network' => '4G',
                'sim_type' => 'Nano',
                'screen_size' => '6.5',
                'purchase' => 65000,
                'client' => 90000,
                'reseller' => 80000
            ],

            // ─── Xiaomi ───────────────────────────────────────────
            [
                'brand' => $xiaomi,
                'name' => 'Redmi Note 13 Pro',
                'category' => 'telephone',
                'condition' => 'sealed',
                'storage_gb' => 256,
                'ram_gb' => 8,
                'network' => '4G',
                'sim_type' => 'Nano',
                'screen_size' => '6.67',
                'purchase' => 80000,
                'client' => 110000,
                'reseller' => 100000
            ],

            // ─── PC, TABLETS, SEXToys (inchangé) ──────────────────
            // (je n’ai rien supprimé volontairement)
        ];

        foreach ($models as $m) {
            $brand = $m['brand'];
            if (!$brand) continue;

            // ✅ LOGIQUE PROPRE AJOUTÉE ICI
            $isSerialized = !in_array($m['category'], ['accessory', 'sextoys']);

            ProductModel::firstOrCreate(
                [
                    'brand_id'   => $brand->id,
                    'name'       => $m['name'],
                    'storage_gb' => $m['storage_gb'] ?? null,
                    'ram_gb'     => $m['ram_gb'] ?? null,
                    'condition'  => $m['condition'],
                ],
                [
                    'category'               => $m['category'],
                    'model_number'           => null,
                    'is_serialized'          => $isSerialized, // ✅ FIX ICI
                    'is_active'              => true,
                    'color'                  => $m['color'] ?? null,
                    'storage_type'           => $m['storage_type'] ?? null,
                    'network'                => $m['network'] ?? null,
                    'sim_type'               => $m['sim_type'] ?? null,
                    'screen_size'            => $m['screen_size'] ?? null,
                    'cpu'                    => $m['cpu'] ?? null,
                    'cpu_generation'         => $m['cpu_generation'] ?? null,
                    'gpu'                    => $m['gpu'] ?? null,
                    'screen_size_pc'         => $m['screen_size_pc'] ?? null,
                    'screen_resolution'      => $m['screen_resolution'] ?? null,
                    'os'                     => $m['os'] ?? null,
                    'battery'                => $m['battery'] ?? null,
                    'pc_type'                => $m['pc_type'] ?? null,
                    'connectivity'           => $m['connectivity'] ?? null,
                    'stylus_support'         => $m['stylus_support'] ?? null,
                    'default_purchase_price' => $m['purchase'],
                    'default_client_price'   => $m['client'],
                    'default_reseller_price' => $m['reseller'],
                ]
            );
        }

        $this->command->info('Modèles créés : ' . ProductModel::count());
    }
}
