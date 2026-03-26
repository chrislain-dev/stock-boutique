<?php

namespace App\Services;

use App\Models\Brand;
use App\Models\ProductModel;
use App\Models\Supplier;
use PhpOffice\PhpSpreadsheet\Cell\DataValidation;
use PhpOffice\PhpSpreadsheet\Spreadsheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use PhpOffice\PhpSpreadsheet\Writer\Xlsx;
use Symfony\Component\HttpFoundation\StreamedResponse;

class ExcelCanvasService
{
    // ─── Couleurs ─────────────────────────────────────────────────────────────
    private const COLOR_HEADER_BG   = 'FF1E293B';
    private const COLOR_HEADER_FG   = 'FFFFFFFF';
    private const COLOR_REQUIRED_BG = 'FFFEF9C3';
    private const COLOR_OPTIONAL_BG = 'FFF8FAFC';
    private const COLOR_REF_BG      = 'FFEFF6FF';
    private const COLOR_BORDER      = 'FFE2E8F0';
    private const MAX_ROWS          = 500;

    // ─── Mappings FR → DB ─────────────────────────────────────────────────────
    public const CATEGORY_MAP = [
        'Téléphone'       => 'telephone',
        'PC / Ordinateur' => 'pc',
        'Tablette'        => 'tablet',
        'Accessoire'      => 'accessory',
        'Sex-toys'        => 'sextoys',
    ];

    public const CONDITION_MAP = [
        'Neuf scellé'   => 'sealed',
        'Venu' => 'refurbished',
        'Occasion'      => 'used',
        'Défectueux'    => 'defective',
    ];

    public const PC_TYPE_MAP = [
        'Laptop'      => 'laptop',
        'Desktop'     => 'desktop',
        'All-in-One'  => 'all_in_one',
        'Mini PC'     => 'mini_pc',
    ];

    public const STATE_MAP = [
        'Disponible'  => 'available',
        'Vendu'       => 'sold',
        'Réservé'     => 'reserved',
        'Retourné'    => 'returned',
        'Défectueux'  => 'defective',
        'En réparation' => 'in_repair',
    ];

    public const LOCATION_MAP = [
        'Boutique'        => 'store',
        'En transit'      => 'transit',
        'Chez le client'  => 'client',
        'Revendeur'       => 'reseller',
        'En réparation'   => 'repair_shop',
    ];

    // ─── Helpers de mapping (utilisés dans les services d'import) ─────────────
    public static function mapCategory(string $label): string
    {
        return self::CATEGORY_MAP[$label] ?? $label;
    }

    public static function mapCondition(string $label): string
    {
        return self::CONDITION_MAP[$label] ?? $label;
    }

    public static function mapPcType(string $label): string
    {
        return self::PC_TYPE_MAP[$label] ?? $label;
    }

    public static function mapState(string $label): string
    {
        return self::STATE_MAP[$label] ?? $label;
    }

    public static function mapLocation(string $label): string
    {
        return self::LOCATION_MAP[$label] ?? $label;
    }

    // =========================================================================
    // PRODUCT MODELS
    // =========================================================================
    public function generateProductModelCanvas(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()
            ->setTitle('Canvas ProductModel')
            ->setDescription('Modèle d\'import pour les modèles de produits — stock-boutique');

        // ── Onglet __ref__ (caché) ─────────────────────────────────────────
        $ref = $spreadsheet->createSheet();
        $ref->setTitle('__ref__');

        // Marques depuis la DB
        $brands = Brand::where('is_active', true)->orderBy('name')->pluck('name')->toArray();
        foreach ($brands as $i => $brand) {
            $ref->setCellValue('A' . ($i + 1), $brand);
        }

        // Catégories — labels FR
        foreach (array_keys(self::CATEGORY_MAP) as $i => $label) {
            $ref->setCellValue('B' . ($i + 1), $label);
        }

        // Conditions — labels FR
        foreach (array_keys(self::CONDITION_MAP) as $i => $label) {
            $ref->setCellValue('C' . ($i + 1), $label);
        }

        // Types PC — labels FR
        foreach (array_keys(self::PC_TYPE_MAP) as $i => $label) {
            $ref->setCellValue('D' . ($i + 1), $label);
        }

        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('ProductModels');

        $brandsCount   = max(count($brands), 1);
        $categoryCount = count(self::CATEGORY_MAP);
        $conditionCount = count(self::CONDITION_MAP);
        $pcTypeCount   = count(self::PC_TYPE_MAP);

        $columns = [
            // ── Champs obligatoires ───────────────────────────────────────
            ['name',                   true,  'free',     null,                                              'Nom du modèle (ex : iPhone 15 Pro)',             'Nom du modèle'],
            ['brand',                  true,  'dropdown', "'__ref__'!\$A\$1:\$A\$" . $brandsCount,           'Marque — choisir dans la liste',                 'Marque'],
            ['category',               true,  'dropdown', "'__ref__'!\$B\$1:\$B\$" . $categoryCount,         'Catégorie — choisir dans la liste',              'Catégorie'],
            ['condition',              true,  'dropdown', "'__ref__'!\$C\$1:\$C\$" . $conditionCount,        'État — choisir dans la liste',                   'État'],
            ['is_serialized',          true,  'free',     null,                                              '1 = géré par IMEI/série  |  0 = par quantité',  'Sérialisé ?'],
            ['storage_gb',             false, 'free',     null,                                              'Stockage en Go (nombre entier)',                 'Stockage (Go)'],

            // ── Informations générales ────────────────────────────────────
            ['model_number',           false, 'free',     null,                                              'Numéro de modèle constructeur',                  'N° de modèle'],
            ['description',            false, 'free',     null,                                              'Description libre',                              'Description'],
            ['color',                  false, 'free',     null,                                              'Couleur',                                        'Couleur'],
            ['is_active',              false, 'free',     null,                                              '1 = actif  |  0 = inactif (défaut : 1)',          'Actif ?'],

            ['default_purchase_price', false, 'free',     null,                                              'Prix d\'achat par défaut (FCFA)',                'Prix achat défaut'],
            ['default_client_price',   false, 'free',     null,                                              'Prix de vente client par défaut (FCFA)',         'Prix client défaut'],
            ['default_reseller_price', false, 'free',     null,                                              'Prix revendeur par défaut (FCFA)',               'Prix revendeur défaut'],

            // ── Téléphone ─────────────────────────────────────────────────
            ['network',                false, 'free',     null,                                              'Réseau : 5G, 4G, 3G',                            'Réseau'],
            ['sim_type',               false, 'free',     null,                                              'Type SIM : Nano, eSIM, Dual SIM',                'Type SIM'],
            ['screen_size',            false, 'free',     null,                                              'Taille écran téléphone (ex : 6.1)',               'Taille écran (tél)'],
            ['battery',                false, 'free',     null,                                              'Capacité batterie',                              'Batterie'],

            // ── PC / Ordinateur ───────────────────────────────────────────
            ['pc_type',                false, 'dropdown', "'__ref__'!\$D\$1:\$D\$" . $pcTypeCount,           'Type PC — choisir dans la liste',                'Type PC'],
            ['cpu',                    false, 'free',     null,                                              'Processeur (ex : Intel Core i7)',                'Processeur'],
            ['cpu_generation',         false, 'free',     null,                                              'Génération du processeur (ex : 12e Gen)',         'Gén. processeur'],
            ['gpu',                    false, 'free',     null,                                              'Carte graphique',                                'Carte graphique'],
            ['ram_gb',                 false, 'free',     null,                                              'RAM en Go (nombre entier)',                      'RAM (Go)'],
            ['storage_type',           false, 'free',     null,                                              'Type de stockage : SSD, HDD, eMMC, NVMe',       'Type stockage'],
            ['screen_size_pc',         false, 'free',     null,                                              'Taille écran PC (ex : 15.6)',                    'Taille écran (PC)'],
            ['screen_resolution',      false, 'free',     null,                                              'Résolution : FHD, QHD, 4K',                     'Résolution'],
            ['os',                     false, 'free',     null,                                              'Système d\'exploitation',                        'Système d\'exploit.'],

            // ── Tablette ──────────────────────────────────────────────────
            ['connectivity',           false, 'free',     null,                                              'Connectivité : WiFi, WiFi+4G',                   'Connectivité'],
            ['stylus_support',         false, 'free',     null,                                              'Stylet : Apple Pencil, S-Pen, Aucun',            'Stylet'],

            // ── Accessoire ────────────────────────────────────────────────
            ['accessory_type',         false, 'free',     null,                                              'Type d\'accessoire : Chargeur, Coque, etc.',     'Type accessoire'],
            ['compatibility',          false, 'free',     null,                                              'Compatibilité : iPhone 15, Universel...',         'Compatibilité'],
            ['connector_type',         false, 'free',     null,                                              'Type de connecteur : USB-C, Lightning...',        'Type connecteur'],

            // ── Stock & Prix ──────────────────────────────────────────────
            ['quantity_stock',         false, 'free',     null,                                              'Stock initial (accessoires non sérialisés)',     'Stock initial'],
            ['stock_minimum',          false, 'free',     null,                                              'Seuil d\'alerte stock',                          'Stock minimum'],
        ];

        $this->buildSheet($sheet, $columns);

        $spreadsheet->getSheet(1)->setSheetState(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::SHEETSTATE_HIDDEN);

        return $this->stream($spreadsheet, 'canvas_product_models.xlsx');
    }

    // =========================================================================
    // PRODUCTS
    // =========================================================================
    public function generateProductCanvas(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setTitle('Canvas Product');

        $ref = $spreadsheet->createSheet();
        $ref->setTitle('__ref__');

        // ProductModels depuis la DB
        $models = ProductModel::with('brand')
            ->where('is_active', true)
            ->orderBy('name')
            ->get()
            ->map(fn($m) => $m->brand->name . ' — ' . $m->name)
            ->toArray();
        foreach ($models as $i => $m) {
            $ref->setCellValue('A' . ($i + 1), $m);
        }

        // Suppliers depuis la DB
        $suppliers = Supplier::where('is_active', true)->orderBy('name')->pluck('name')->toArray();
        foreach ($suppliers as $i => $s) {
            $ref->setCellValue('B' . ($i + 1), $s);
        }

        // États — labels FR
        foreach (array_keys(self::STATE_MAP) as $i => $label) {
            $ref->setCellValue('C' . ($i + 1), $label);
        }

        // Emplacements — labels FR
        foreach (array_keys(self::LOCATION_MAP) as $i => $label) {
            $ref->setCellValue('D' . ($i + 1), $label);
        }

        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Products');

        $modelsCount    = max(count($models), 1);
        $suppliersCount = max(count($suppliers), 1);
        $statesCount    = count(self::STATE_MAP);
        $locationsCount = count(self::LOCATION_MAP);

        $columns = [
            ['product_model',  true,  'dropdown', "'__ref__'!\$A\$1:\$A\$" . $modelsCount,    'Modèle (Marque — Nom)',                  'Modèle'],
            ['imei',           false, 'free',     null,                                        'IMEI (téléphones uniquement)',           'IMEI'],
            ['serial_number',  false, 'free',     null,                                        'Numéro de série',                       'N° de série'],
            ['state',          true,  'dropdown', "'__ref__'!\$C\$1:\$C\$" . $statesCount,    'État du produit — choisir dans la liste', 'État'],
            ['location',       true,  'dropdown', "'__ref__'!\$D\$1:\$D\$" . $locationsCount, 'Emplacement — choisir dans la liste',    'Emplacement'],
            ['purchase_price', true,  'free',     null,                                        'Prix d\'achat réel (FCFA)',              'Prix achat'],
            ['client_price',   true,  'free',     null,                                        'Prix de vente client (FCFA)',            'Prix client'],
            ['reseller_price', true,  'free',     null,                                        'Prix revendeur (FCFA)',                  'Prix revendeur'],
            ['purchase_date',  false, 'free',     null,                                        'Date d\'achat (YYYY-MM-DD)',             'Date achat'],
            ['supplier',       false, 'dropdown', "'__ref__'!\$B\$1:\$B\$" . $suppliersCount, 'Fournisseur — choisir dans la liste',    'Fournisseur'],
            ['defects',        false, 'free',     null,                                        'Défauts constatés sur cette unité',      'Défauts'],
            ['notes',          false, 'free',     null,                                        'Notes libres',                          'Notes'],
        ];

        $this->buildSheet($sheet, $columns);
        $spreadsheet->getSheet(1)->setSheetState(\PhpOffice\PhpSpreadsheet\Worksheet\Worksheet::SHEETSTATE_HIDDEN);

        return $this->stream($spreadsheet, 'canvas_products.xlsx');
    }

    // =========================================================================
    // RESELLERS
    // =========================================================================
    public function generateResellerCanvas(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setTitle('Canvas Revendeur');

        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Revendeurs');

        $columns = [
            ['name',            true,  'free', null, 'Nom complet du revendeur',                    'Nom'],
            ['phone',           true,  'free', null, 'Téléphone principal (unique, ex: +22901020304)', 'Téléphone'],
            ['phone_secondary', false, 'free', null, 'Téléphone secondaire',                        'Tél. secondaire'],
            ['email',           false, 'free', null, 'Adresse email',                               'Email'],
            ['address',         false, 'free', null, 'Adresse physique',                            'Adresse'],
            ['notes',           false, 'free', null, 'Notes libres',                                'Notes'],
            ['is_active',       false, 'free', null, '1 = actif | 0 = inactif (défaut: 1)',         'Actif ?'],
        ];

        $this->buildSheet($sheet, $columns);

        return $this->stream($spreadsheet, 'canvas_revendeurs.xlsx');
    }

    // =========================================================================
    // SUPPLIERS
    // =========================================================================
    public function generateSupplierCanvas(): StreamedResponse
    {
        $spreadsheet = new Spreadsheet();
        $spreadsheet->getProperties()->setTitle('Canvas Fournisseur');

        $spreadsheet->setActiveSheetIndex(0);
        $sheet = $spreadsheet->getActiveSheet();
        $sheet->setTitle('Fournisseurs');

        $columns = [
            ['name',            true,  'free', null, 'Nom du fournisseur',                       'Nom'],
            ['phone',           true,  'free', null, 'Téléphone principal (unique)',              'Téléphone'],
            ['phone_secondary', false, 'free', null, 'Téléphone secondaire',                     'Tél. secondaire'],
            ['email',           false, 'free', null, 'Email',                                    'Email'],
            ['address',         false, 'free', null, 'Adresse',                                  'Adresse'],
            ['country',         false, 'free', null, 'Pays (ex: Bénin, Nigeria, Chine...)',      'Pays'],
            ['notes',           false, 'free', null, 'Notes libres',                             'Notes'],
            ['is_active',       false, 'free', null, '1 = actif | 0 = inactif (défaut: 1)',      'Actif ?'],
        ];

        $this->buildSheet($sheet, $columns);

        return $this->stream($spreadsheet, 'canvas_fournisseurs.xlsx');
    }

    // =========================================================================
    // HELPERS PRIVÉS
    // =========================================================================

    private function buildSheet(
        \PhpOffice\PhpSpreadsheet\Worksheet\Worksheet $sheet,
        array $columns
    ): void {
        $totalCols = count($columns);
        $lastCol   = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($totalCols);

        // ── Ligne 1 : Légende ──────────────────────────────────────────────
        $sheet->setCellValue('A1', '🟡 Jaune = obligatoire   |   🔵 Bleu = liste déroulante (ne pas saisir manuellement)   |   Gris = optionnel');
        $sheet->mergeCells('A1:' . $lastCol . '1');
        $sheet->getStyle('A1')->applyFromArray([
            'font'      => ['bold' => true, 'size' => 10, 'color' => ['argb' => 'FF475569']],
            'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => 'FFF1F5F9']],
            'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
        ]);
        $sheet->getRowDimension(1)->setRowHeight(22);

        // ── Ligne 2 : En-têtes ────────────────────────────────────────────
        foreach ($columns as $colIdx => $col) {
            [$header, $required, $type] = $col;
            $cellAddr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1) . '2';
            $label    = $col[5] ?? strtoupper($header);
            $sheet->setCellValue($cellAddr, $label);

            $sheet->getStyle($cellAddr)->applyFromArray([
                'font' => [
                    'bold'  => true,
                    'size'  => 10,
                    'color' => ['argb' => self::COLOR_HEADER_FG],
                ],
                'fill' => [
                    'fillType' => Fill::FILL_SOLID,
                    'color'    => ['argb' => self::COLOR_HEADER_BG],
                ],
                'alignment' => [
                    'horizontal' => Alignment::HORIZONTAL_CENTER,
                    'vertical'   => Alignment::VERTICAL_CENTER,
                    'wrapText'   => true,
                ],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::COLOR_BORDER]],
                ],
            ]);

            // ── Ligne 3 : Indicateur ──────────────────────────────────
            $hintAddr = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1) . '3';
            $hint     = $type === 'dropdown' ? '▼ liste' : ($required ? '* requis' : 'optionnel');
            $bgColor  = $type === 'dropdown'
                ? self::COLOR_REF_BG
                : ($required ? self::COLOR_REQUIRED_BG : self::COLOR_OPTIONAL_BG);

            $sheet->setCellValue($hintAddr, $hint);
            $sheet->getStyle($hintAddr)->applyFromArray([
                'font'      => ['italic' => true, 'size' => 8, 'color' => ['argb' => 'FF64748B']],
                'fill'      => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => $bgColor]],
                'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
            ]);

            // ── Commentaire sur l'en-tête ──────────────────────────────
            $comment = $col[4] ?? null;
            if ($comment) {
                $richText = new \PhpOffice\PhpSpreadsheet\RichText\RichText();
                $richText->createTextRun($comment);
                $sheet->getComment($cellAddr)->setText($richText);
                $sheet->getComment($cellAddr)->setWidth('200pt');
                $sheet->getComment($cellAddr)->setHeight('50pt');
            }
        }
        $sheet->getRowDimension(2)->setRowHeight(28);
        $sheet->getRowDimension(3)->setRowHeight(16);

        // ── Lignes de données (4 → MAX_ROWS+3) ────────────────────────
        $dataStart = 4;
        $dataEnd   = self::MAX_ROWS + 3;

        foreach ($columns as $colIdx => $col) {
            [$header, $required, $type, $refRange] = $col;
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);

            $bgColor = $type === 'dropdown'
                ? 'FFDBEAFE'
                : ($required ? self::COLOR_REQUIRED_BG : self::COLOR_OPTIONAL_BG);

            $sheet->getStyle("{$colLetter}{$dataStart}:{$colLetter}{$dataEnd}")->applyFromArray([
                'fill' => ['fillType' => Fill::FILL_SOLID, 'color' => ['argb' => $bgColor]],
                'borders' => [
                    'allBorders' => ['borderStyle' => Border::BORDER_THIN, 'color' => ['argb' => self::COLOR_BORDER]],
                ],
                'alignment' => ['vertical' => Alignment::VERTICAL_CENTER],
            ]);

            if ($type === 'dropdown' && $refRange) {
                $validation = new DataValidation();
                $validation->setType(DataValidation::TYPE_LIST);
                $validation->setErrorStyle(DataValidation::STYLE_STOP);
                $validation->setAllowBlank(!$required);
                $validation->setShowDropDown(true);
                $validation->setShowErrorMessage(true);
                $validation->setErrorTitle('Valeur non autorisée');
                $validation->setError('Veuillez choisir une valeur dans la liste déroulante.');
                $validation->setFormula1($refRange);

                for ($row = $dataStart; $row <= $dataEnd; $row++) {
                    $sheet->getCell("{$colLetter}{$row}")->setDataValidation(clone $validation);
                }
            }
        }

        // ── Largeurs de colonnes ───────────────────────────────────────
        foreach ($columns as $colIdx => $col) {
            $colLetter = \PhpOffice\PhpSpreadsheet\Cell\Coordinate::stringFromColumnIndex($colIdx + 1);
            $sheet->getColumnDimension($colLetter)->setWidth(20);
        }

        $sheet->freezePane('A4');
    }

    private function stream(Spreadsheet $spreadsheet, string $filename): StreamedResponse
    {
        $writer = new Xlsx($spreadsheet);

        return response()->streamDownload(function () use ($writer) {
            $writer->save('php://output');
        }, $filename, [
            'Content-Type'        => 'application/vnd.openxmlformats-officedocument.spreadsheetml.sheet',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control'       => 'max-age=0',
        ]);
    }
}
