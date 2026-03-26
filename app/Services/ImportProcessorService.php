<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\ProductModel;
use App\Models\Supplier;
use PhpOffice\PhpSpreadsheet\IOFactory;

class ImportProcessorService
{
    // Score minimum (0-100) pour suggérer une correction fuzzy
    private const FUZZY_THRESHOLD = 70;

    // ── Enums valides ──────────────────────────────────────────────────────────
    private const CATEGORY_VALUES  = ['telephone', 'pc', 'tablet', 'accessory', 'sextoys'];
    private const CONDITION_VALUES = ['sealed', 'refurbished', 'used', 'defective'];
    private const PC_TYPE_VALUES   = ['laptop', 'desktop', 'all_in_one', 'mini_pc'];
    private const STATE_VALUES     = ['available', 'sold', 'reserved', 'returned', 'defective', 'in_repair'];
    private const LOCATION_VALUES  = ['store', 'transit', 'client', 'reseller', 'repair_shop'];

    /**
     * Point d'entrée principal.
     * Retourne un tableau structuré :
     * [
     *   'rows'      => [ [status, data, issues, suggestions], ... ],
     *   'summary'   => ['ok' => int, 'warnings' => int, 'errors' => int],
     *   'importable'=> bool,  // true si au moins 1 ligne sans erreur bloquante
     * ]
     */
    public function analyze(string $filePath, string $type): array
    {
        $spreadsheet = IOFactory::load($filePath);
        $sheet       = $spreadsheet->getActiveSheet();
        $rows        = $sheet->toArray(null, true, true, true);

        // Récupérer la ligne d'en-têtes (ligne 2 dans nos canvas)
        $headerRow = null;
        foreach ($rows as $rowIndex => $row) {
            // La ligne 2 contient les en-têtes en MAJUSCULES
            $firstCell = strtolower(trim((string) reset($row)));
            if ($rowIndex === 2 || in_array($firstCell, $this->getExpectedHeaders($type))) {
                $headerRow = array_map(fn($v) => strtolower(trim((string) $v)), $row);
                $dataStartRow = $rowIndex + 2; // +1 pour la ligne hint, +1 pour commencer les données
                break;
            }
        }

        if (!$headerRow) {
            return [
                'rows'       => [],
                'summary'    => ['ok' => 0, 'warnings' => 0, 'errors' => 1],
                'importable' => false,
                'error'      => 'Format de fichier invalide. Utilisez le canvas téléchargé depuis l\'application.',
            ];
        }

        // Charger les références DB
        $references = $this->loadReferences($type);

        $results = [];
        $summary = ['ok' => 0, 'warnings' => 0, 'errors' => 0];

        foreach ($rows as $rowIndex => $row) {
            if ($rowIndex < ($dataStartRow ?? 4)) continue;

            // Ignorer les lignes vides
            $values = array_map(fn($v) => trim((string) $v), $row);
            if (count(array_filter($values)) === 0) continue;

            // Mapper les valeurs par nom de colonne
            $data = [];
            foreach ($headerRow as $colLetter => $colName) {
                if ($colName) {
                    $data[$colName] = trim((string) ($row[$colLetter] ?? ''));
                }
            }

            $rowResult = $this->validateRow($data, $type, $references, $rowIndex);
            $results[] = $rowResult;

            match ($rowResult['status']) {
                'ok'      => $summary['ok']++,
                'warning' => $summary['warnings']++,
                'error'   => $summary['errors']++,
            };
        }

        return [
            'rows'       => $results,
            'summary'    => $summary,
            'importable' => $summary['ok'] > 0 || $summary['warnings'] > 0,
        ];
    }

    /**
     * Applique les corrections confirmées par l'utilisateur et insère en DB.
     * $confirmedRows = les lignes avec les suggestions acceptées/rejetées.
     */
    public function import(array $confirmedRows, string $type): array
    {
        $imported = 0;
        $failed   = [];

        foreach ($confirmedRows as $row) {
            if ($row['status'] === 'error') continue;
            if ($row['skip'] ?? false) continue;

            try {
                $data = $row['data'];

                // Appliquer les corrections suggérées acceptées
                foreach ($row['accepted_suggestions'] ?? [] as $field => $correctedValue) {
                    $data[$field] = $correctedValue;
                }

                $this->insertRow($data, $type);
                $imported++;
            } catch (\Throwable $e) {
                $failed[] = ['row' => $row['row_number'], 'error' => $e->getMessage()];
            }
        }

        return ['imported' => $imported, 'failed' => $failed];
    }

    // =========================================================================
    // VALIDATION PAR TYPE
    // =========================================================================

    private function validateRow(array $data, string $type, array $references, int $rowNumber): array
    {
        $issues      = [];  // erreurs bloquantes
        $suggestions = [];  // suggestions fuzzy

        match ($type) {
            'product_model' => $this->validateProductModel($data, $references, $issues, $suggestions),
            'product'       => $this->validateProduct($data, $references, $issues, $suggestions),
            'reseller'      => $this->validateReseller($data, $issues),
            'supplier'      => $this->validateSupplier($data, $issues),
        };

        $status = count($issues) > 0
            ? 'error'
            : (count($suggestions) > 0 ? 'warning' : 'ok');

        return [
            'row_number'  => $rowNumber,
            'status'      => $status,
            'data'        => $data,
            'issues'      => $issues,
            'suggestions' => $suggestions,
        ];
    }

    private function validateProductModel(array &$data, array $refs, array &$issues, array &$suggestions): void
    {
        // Champs obligatoires
        $this->requireField($data, 'name', $issues);
        $this->requireField($data, 'brand', $issues);
        $this->requireField($data, 'category', $issues);
        $this->requireField($data, 'condition', $issues);

        // brand → fuzzy match contre la DB
        if (!empty($data['brand'])) {
            $this->fuzzyMatch($data, 'brand', $refs['brands'], $issues, $suggestions);
        }

        // Enums stricts
        $this->validateEnum($data, 'category', self::CATEGORY_VALUES, $issues, $suggestions);
        $this->validateEnum($data, 'condition', self::CONDITION_VALUES, $issues, $suggestions);
        if (!empty($data['pc_type'])) {
            $this->validateEnum($data, 'pc_type', self::PC_TYPE_VALUES, $issues, $suggestions);
        }

        // is_serialized : 0 ou 1
        if (isset($data['is_serialized']) && $data['is_serialized'] !== '') {
            if (!in_array($data['is_serialized'], ['0', '1'])) {
                $issues[] = 'is_serialized doit être 0 ou 1.';
            }
        }

        // Prix : entiers
        foreach (['default_purchase_price', 'default_client_price', 'default_reseller_price'] as $field) {
            if (!empty($data[$field]) && !ctype_digit($data[$field])) {
                $issues[] = "{$field} doit être un nombre entier (FCFA).";
            }
        }
    }

    private function validateProduct(array &$data, array $refs, array &$issues, array &$suggestions): void
    {
        $this->requireField($data, 'product_model', $issues);
        $this->requireField($data, 'state', $issues);
        $this->requireField($data, 'location', $issues);
        $this->requireField($data, 'purchase_price', $issues);
        $this->requireField($data, 'client_price', $issues);
        $this->requireField($data, 'reseller_price', $issues);

        // product_model → fuzzy match
        if (!empty($data['product_model'])) {
            $this->fuzzyMatch($data, 'product_model', $refs['product_models'], $issues, $suggestions);
        }

        // supplier → fuzzy match (optionnel)
        if (!empty($data['supplier'])) {
            $this->fuzzyMatch($data, 'supplier', $refs['suppliers'], $issues, $suggestions);
        }

        $this->validateEnum($data, 'state', self::STATE_VALUES, $issues, $suggestions);
        $this->validateEnum($data, 'location', self::LOCATION_VALUES, $issues, $suggestions);

        // Prix
        foreach (['purchase_price', 'client_price', 'reseller_price'] as $field) {
            if (!empty($data[$field]) && !ctype_digit($data[$field])) {
                $issues[] = "{$field} doit être un nombre entier (FCFA).";
            }
        }

        // Date
        if (!empty($data['purchase_date'])) {
            $this->validateDate($data['purchase_date'], $issues);
        }
    }

    private function validateReseller(array &$data, array &$issues): void
    {
        $this->requireField($data, 'name', $issues);
        $this->requireField($data, 'phone', $issues);
    }

    private function validateSupplier(array &$data, array &$issues): void
    {
        $this->requireField($data, 'name', $issues);
        $this->requireField($data, 'phone', $issues);
    }

    // =========================================================================
    // HELPERS DE VALIDATION
    // =========================================================================

    private function requireField(array $data, string $field, array &$issues): void
    {
        if (empty($data[$field])) {
            $issues[] = "Le champ « {$field} » est obligatoire.";
        }
    }

    /**
     * Fuzzy match : exact → ok, proche → suggestion, rien → erreur.
     */
    private function fuzzyMatch(
        array  &$data,
        string $field,
        array  $allowedValues,
        array  &$issues,
        array  &$suggestions
    ): void {
        $input = $data[$field];

        // Exact match (insensible à la casse)
        foreach ($allowedValues as $allowed) {
            if (strtolower($input) === strtolower($allowed)) {
                $data[$field] = $allowed; // normalise la casse
                return;
            }
        }

        // Fuzzy match
        $best      = null;
        $bestScore = 0;

        foreach ($allowedValues as $allowed) {
            similar_text(strtolower($input), strtolower($allowed), $pct);
            if ($pct > $bestScore) {
                $bestScore = $pct;
                $best      = $allowed;
            }
        }

        if ($bestScore >= self::FUZZY_THRESHOLD && $best !== null) {
            $suggestions[] = [
                'field'      => $field,
                'input'      => $input,
                'suggestion' => $best,
                'score'      => round($bestScore),
                'message'    => "« {$input} » non reconnu — vouliez-vous dire « {$best} » ? ({$bestScore}% de similarité)",
            ];
        } else {
            $available = implode(', ', array_slice($allowedValues, 0, 5));
            $issues[]  = "« {$input} » non reconnu pour le champ {$field}. Valeurs disponibles : {$available}...";
        }
    }

    private function validateEnum(array &$data, string $field, array $allowed, array &$issues, array &$suggestions): void
    {
        if (empty($data[$field])) return;

        if (in_array($data[$field], $allowed)) return;

        // Fuzzy sur les enums aussi
        $this->fuzzyMatch($data, $field, $allowed, $issues, $suggestions);
    }

    private function validateDate(string $date, array &$issues): void
    {
        if (!\DateTime::createFromFormat('Y-m-d', $date)) {
            $issues[] = "purchase_date doit être au format YYYY-MM-DD (ex: 2024-03-15).";
        }
    }

    // =========================================================================
    // INSERTION EN DB
    // =========================================================================

    private function insertRow(array $data, string $type): void
    {
        match ($type) {
            'product_model' => $this->insertProductModel($data),
            'product'       => $this->insertProduct($data),
            'reseller'      => $this->insertReseller($data),
            'supplier'      => $this->insertSupplier($data),
        };
    }

    private function insertProductModel(array $data): void
    {
        $brand = Brand::where('name', $data['brand'])->firstOrFail();

        \App\Models\ProductModel::create([
            'name'                   => $data['name'],
            'brand_id'               => $brand->id,
            'model_number'           => $data['model_number'] ?: null,
            'category'               => $data['category'],
            'condition'              => $data['condition'],
            'description'            => $data['description'] ?: null,
            'is_serialized'          => ($data['is_serialized'] ?? '1') === '1',
            'color'                  => $data['color'] ?: null,
            'ram_gb'                 => $data['ram_gb'] ?: null,
            'storage_gb'             => $data['storage_gb'] ?: null,
            'storage_type'           => $data['storage_type'] ?: null,
            'network'                => $data['network'] ?: null,
            'sim_type'               => $data['sim_type'] ?: null,
            'screen_size'            => $data['screen_size'] ?: null,
            'cpu'                    => $data['cpu'] ?: null,
            'cpu_generation'         => $data['cpu_generation'] ?: null,
            'gpu'                    => $data['gpu'] ?: null,
            'screen_size_pc'         => $data['screen_size_pc'] ?: null,
            'screen_resolution'      => $data['screen_resolution'] ?: null,
            'os'                     => $data['os'] ?: null,
            'battery'                => $data['battery'] ?: null,
            'pc_type'                => $data['pc_type'] ?: null,
            'connectivity'           => $data['connectivity'] ?: null,
            'stylus_support'         => $data['stylus_support'] ?: null,
            'accessory_type'         => $data['accessory_type'] ?: null,
            'compatibility'          => $data['compatibility'] ?: null,
            'connector_type'         => $data['connector_type'] ?: null,
            'quantity_stock'         => $data['quantity_stock'] ?: 0,
            'stock_minimum'          => $data['stock_minimum'] ?: 0,
            'default_purchase_price' => $data['default_purchase_price'] ?: null,
            'default_client_price'   => $data['default_client_price'] ?: null,
            'default_reseller_price' => $data['default_reseller_price'] ?: null,
            'is_active'              => ($data['is_active'] ?? '1') !== '0',
        ]);
    }

    private function insertProduct(array $data): void
    {
        // Résoudre le model : "Apple — iPhone 15 Pro" → brand + name
        [$brandName, $modelName] = explode(' — ', $data['product_model'], 2) + [null, null];

        $model = \App\Models\ProductModel::whereHas('brand', fn($q) => $q->where('name', trim($brandName)))
            ->where('name', trim($modelName))
            ->firstOrFail();

        $supplierId = null;
        if (!empty($data['supplier'])) {
            $supplierId = Supplier::where('name', $data['supplier'])->value('id');
        }

        \App\Models\Product::create([
            'product_model_id' => $model->id,
            'imei'             => $data['imei'] ?: null,
            'serial_number'    => $data['serial_number'] ?: null,
            'state'            => $data['state'],
            'location'         => $data['location'],
            'purchase_price'   => $data['purchase_price'],
            'client_price'     => $data['client_price'],
            'reseller_price'   => $data['reseller_price'],
            'purchase_date'    => $data['purchase_date'] ?: null,
            'supplier_id'      => $supplierId,
            'defects'          => $data['defects'] ?: null,
            'notes'            => $data['notes'] ?: null,
        ]);
    }

    private function insertReseller(array $data): void
    {
        \App\Models\Reseller::create([
            'name'            => $data['name'],
            'phone'           => $data['phone'],
            'phone_secondary' => $data['phone_secondary'] ?: null,
            'email'           => $data['email'] ?: null,
            'address'         => $data['address'] ?: null,
            'notes'           => $data['notes'] ?: null,
            'is_active'       => ($data['is_active'] ?? '1') !== '0',
        ]);
    }

    private function insertSupplier(array $data): void
    {
        Supplier::create([
            'name'            => $data['name'],
            'phone'           => $data['phone'],
            'phone_secondary' => $data['phone_secondary'] ?: null,
            'email'           => $data['email'] ?: null,
            'address'         => $data['address'] ?: null,
            'country'         => $data['country'] ?: null,
            'notes'           => $data['notes'] ?: null,
            'is_active'       => ($data['is_active'] ?? '1') !== '0',
        ]);
    }

    // =========================================================================
    // CHARGEMENT DES RÉFÉRENCES DB
    // =========================================================================

    private function loadReferences(string $type): array
    {
        return match ($type) {
            'product_model' => [
                'brands' => Brand::where('is_active', true)->pluck('name')->toArray(),
            ],
            'product' => [
                'product_models' => ProductModel::with('brand')
                    ->where('is_active', true)
                    ->get()
                    ->map(fn($m) => $m->brand->name . ' — ' . $m->name)
                    ->toArray(),
                'suppliers' => Supplier::where('is_active', true)->pluck('name')->toArray(),
            ],
            default => [],
        };
    }

    private function getExpectedHeaders(string $type): array
    {
        return match ($type) {
            'product_model' => ['name', 'brand', 'category'],
            'product'       => ['product_model', 'state', 'location'],
            'reseller'      => ['name', 'phone'],
            'supplier'      => ['name', 'phone'],
        };
    }
}
