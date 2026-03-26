<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\ProductModel;
use App\Models\Product;
use App\Models\Brand;
use App\Enums\ProductState;
use App\Enums\ProductLocation;

class ProductModelSeeder extends Seeder
{
    public function run(): void
    {
        $apple = Brand::where('name', 'Apple')->first();

        if (!$apple) {
            $this->command->error('Brand Apple non trouvé');
            return;
        }

        // ═══════════════════════════════════════════════════════
        // ACCESSOIRES — catégorie 'accessory', non sérialisés
        // Format : [nom, description, prix_achat, prix_client, prix_revendeur, stock_min, stock, vendu]
        // ═══════════════════════════════════════════════════════
        $accessories = [
            ['Pochette Flamme Iphone 11', '(3 gris et 2 violet)', 1000, 5000, 3000, 5, 5, 0],
            ['Pochette Flamme Iphone 11pro', '3 gris et 2 violet', 1000, 5000, 3000, 5, 5, 0],
            ['Pochette Flamme Iphone 12promax', '2gris 3or et 5violet', 1000, 5000, 3000, 5, 10, 0],
            ['Pochette Flamme Iphone 14pro', '1or 2gris 2noires et 3 violet', 1000, 5000, 3000, 5, 8, 0],
            ['Pochette Flamme Iphone 14promax', 'gris', 1000, 5000, 3000, 5, 5, 0],
            ['Pochette Flamme Iphone 15pro', '1or 2noires 3gris', 1000, 5000, 3000, 5, 6, 0],
            ['Pochette Flamme Iphone 15promax', '1violet 2 or', 1000, 5000, 3000, 5, 3, 0],
            ['Pochette Silicone Iphone 13promax', '2noires 1 verte', 1000, 5000, 5000, 5, 3, 0],
            ['Pochette Silicone Iphone 16', null, 1000, 10000, 5000, 5, 34, 0],
            ['Pochette Silicone Iphone 16plus', null, 1000, 10000, 5000, 5, 21, 0],
            ['Pochette Silicone Iphone 16pro', null, 1000, 10000, 5000, 5, 24, 0],
            ['Pochette Silicone Iphone 16promax', null, 1000, 10000, 5000, 5, 39, 0],
            ['Pochette Silicone Iphone 17promax', null, 2000, 8000, 5000, 5, 2, 0],
            ['Pochette ClearTransparant Iphone 16', null, 1000, 10000, 5000, 5, 24, 0],
            ['Pochette ClearTransparant Iphone 16pro', null, 1000, 10000, 5000, 5, 14, 0],
            ['Pochette ClearTransparant Iphone 16promax', null, 1000, 10000, 5000, 5, 35, 0],
            ['Pochette ClearTransparant Iphone Air', null, 1000, 10000, 5000, 5, 13, 0],
            ['Pochette NewSilicone Iphone 17promax', 'vert, orange et bleu', 500, 10000, 8000, 5, 58, 2],
            ['Pochette NewSilicone Iphone 17pro', 'citron, noir et orange', 500, 10000, 8000, 5, 40, 0],
            ['Pochette NewSilicone Iphone Air', 'vert', 500, 10000, 8000, 5, 5, 1],
            ['Pochette NewZone Iphone 17promax', 'bleu; orange, blanc et argent', 500, 10000, 8000, 5, 50, 0],
            ['Pochette NewZone Iphone 17pro', 'argent, noir, blanc et orange', 500, 10000, 8000, 5, 40, 0],
            ['Pochette NewZone Iphone Air', 'argent, marron et blanc', 500, 10000, 8000, 5, 30, 0],
            ['Pochette NewZone Iphone 17', 'blanc', 500, 10000, 8000, 5, 10, 0],
            ['Pochette NewZone Iphone 16promax', 'Blanc, marron, noir et argent', 500, 10000, 8000, 5, 40, 0],
            ['Pochette NewZone Iphone 16pro', 'marron et argent', 500, 10000, 8000, 5, 20, 0],
            ['Pochette NewZone Iphone 16', 'noir, blanc et argent', 500, 10000, 8000, 5, 30, 0],
            ['Pochette TransparantMotif Iphone 17promax', null, 500, 10000, 8000, 5, 104, 0],
            ['Pochette TransparantMotif Iphone 17pro', null, 500, 10000, 8000, 5, 68, 0],
            ['Pochette TransparantMotif Iphone Air', null, 500, 10000, 8000, 5, 70, 0],
            ['Pochette TransparantMotif Iphone 17', null, 500, 10000, 8000, 5, 10, 0],
            ['Pochette TransparantMotif Iphone 16promax', null, 500, 10000, 8000, 5, 47, 0],
            ['Pochette TransparantMotif Iphone 16pro', null, 500, 10000, 8000, 5, 13, 0],
            ['Pochette TransparantMotif Iphone 16plus', null, 500, 10000, 8000, 5, 49, 0],
            ['Pochette TransparantMotif Iphone 16', null, 500, 10000, 8000, 5, 66, 0],
            ['Pochette TransparantMotif Iphone 15promax', null, 500, 5000, 3000, 5, 15, 0],
            ['Pochette TransparantMotif Iphone 15pro', null, 500, 5000, 3000, 5, 10, 0],
            ['Pochette TransparantMotif Iphone 15plus', null, 500, 5000, 3000, 5, 21, 0],
            ['Pochette TransparantMotif Iphone 15', null, 500, 5000, 5000, 5, 24, 0],
            ['Pochette TransparantMotif Iphone 14promax', null, 500, 5000, 3000, 5, 13, 0],
            ['Pochette TransparantMotif Iphone 14pro', null, 500, 5000, 3000, 5, 11, 0],
            ['Pochette TransparantMotif Iphone 14plus', null, 500, 5000, 3000, 5, 4, 0],
            ['Pochette TransparantMotif Iphone 14', null, 500, 5000, 3000, 5, 12, 0],
            ['Pochette TransparantMotif Iphone 13promax', null, 500, 5000, 3000, 5, 6, 0],
            ['Pochette TransparantMotif Iphone 13pro', null, 500, 5000, 3000, 5, 6, 0],
            ['Pochette TransparantMotif Iphone 13/14/15', null, 500, 5000, 3000, 5, 57, 0],
            ['Pochette TransparantMotif Iphone 12promax', null, 500, 5000, 3000, 5, 4, 0],
            ['Pochette TransparantMotif Iphone 12pro', null, 500, 5000, 3000, 5, 3, 0],
            ['Pochette TransparantMotif Iphone 12', null, 500, 5000, 3000, 5, 16, 0],
            ['Pochette TransparantMotif Iphone 11pro', null, 500, 5000, 3000, 5, 5, 0],
            ['Pochette TransparantMotif Iphone 11', null, 500, 5000, 3000, 5, 12, 0],
            ['Pochette TransparantMotif Iphone Xr', null, 500, 3000, 2000, 5, 5, 0],
            ['Chargeur Watch', null, 1000, 10000, 8000, 5, 100, 0],
            ['Chargeur Magsafe', null, 1000, 10000, 8000, 5, 50, 0],
            ['Ecouteur Type C', null, 500, 10000, 8000, 5, 100, 0],
            ['Ecouteur Simple', null, 500, 10000, 8000, 5, 47, 0],
            ['Cable Type C 2m', null, 1000, 10000, 8000, 5, 588, 0],
            ['Cable Type C 1m', null, 500, 5000, 5000, 5, 0, 0],
            ['Tete Mackbook', null, 5000, 25000, 20000, 5, 25, 0],
            ['Chargeur Voiture', null, 500, 5000, 3000, 5, 50, 0],
            ['Tete Chargeur', null, 100, 5000, 5000, 5, 496, 0],
            ['Pochette Ipad 10/11', null, 2000, 15000, 10000, 5, 141, 9],
            ['Pochette Ipad Pro M1', null, 2000, 15000, 10000, 5, 21, 0],
            ['Pochette Ipad Pro M4', null, 2000, 20000, 15000, 5, 9, 0],
        ];

        foreach ($accessories as $p) {
            $model = ProductModel::create([
                'name'                   => $p[0],
                'description'            => $p[1],
                'brand_id'               => $apple->id,
                'category'               => 'accessory',
                'condition'              => 'sealed',
                'is_serialized'          => false,
                'quantity_stock'         => $p[6] ?? 0,
                'quantity_sold'          => $p[7] ?? 0,
                'stock_minimum'          => $p[5],
                'default_purchase_price' => $p[2],
                'default_client_price'   => $p[3],
                'default_reseller_price' => $p[4],
                'is_active'              => true,
            ]);

            $this->syncAccessoryProduct($model);
        }

        // ═══════════════════════════════════════════════════════
        // TÉLÉPHONES — catégorie 'telephone', sérialisés
        // Pas de proxy Product ici — le stock se gère par IMEI
        // ═══════════════════════════════════════════════════════
        $phones = [
            [
                'brand_id'               => $apple->id,
                'name'                   => 'iPhone 17 Pro Max',
                'category'               => 'telephone',
                'condition'              => 'refurbished',
                'color'                  => 'Bleu Nuit',
                'is_serialized'          => true,
                'default_purchase_price' => 750000,
                'default_client_price'   => 850000,
                'default_reseller_price' => 800000,
                'is_active'              => true,
            ],
            // ← Ajoute tes autres téléphones ici avec le même format
        ];

        foreach ($phones as $phone) {
            ProductModel::create($phone);
        }
    }

    private function syncAccessoryProduct(ProductModel $model): void
    {
        $existing = Product::where('product_model_id', $model->id)
            ->whereNull('imei')
            ->whereNull('serial_number')
            ->first();

        $data = [
            'product_model_id' => $model->id,
            'state'            => ProductState::AVAILABLE,
            'location'         => ProductLocation::STORE,
            'purchase_price'   => $model->default_purchase_price ?? 0,
            'client_price'     => $model->default_client_price   ?? 0,
            'reseller_price'   => $model->default_reseller_price ?? 0,
        ];

        if ($existing) {
            $existing->update($data);
        } else {
            Product::create($data);
        }
    }
}
