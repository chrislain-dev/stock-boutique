<?php

namespace App\Livewire\Products;

use App\Enums\ProductCondition;
use App\Enums\ProductLocation;
use App\Enums\ProductState;
use App\Models\Product;
use App\Models\ProductModel;
use App\Models\Supplier;
use App\Services\ProductService;
use Livewire\Component;
use Mary\Traits\Toast;

use Livewire\Attributes\On;

class Edit extends Component
{
    use Toast;

    public Product $product;

    // ─── Champs ───────────────────────────────────────────────
    public ?int $product_model_id = null;
    public string $imei           = '';
    public string $serial_number  = '';
    public string $condition      = '';
    public string $state          = '';
    public string $location       = '';
    public string $defects        = '';
    public int $purchase_price  = 0;
    public int $client_price    = 0;
    public int $reseller_price  = 0;
    public string $purchase_date  = '';
    public ?int $supplier_id      = null;
    public string $notes          = '';
    public string $price_change_reason = '';

    // ─── Détecter si les prix ont changé ──────────────────────
    public int $original_purchase_price = 0;
    public int $original_client_price   = 0;
    public int $original_reseller_price = 0;

    public bool $showConditionModal = false;
    public string $pendingCondition = '';
    public ?int $suggestedModelId   = null;
    public array $similarModels     = [];

    private bool $updatingCondition = false;

    public function mount(Product $product): void
    {
        abort_if(!request()->user()->isAdmin(), 403);
        abort_if($product->state->value === 'sold', 403, 'Ce produit a déjà été vendu et ne peut plus être modifié.');

        $this->product = $product;

        $this->product_model_id         = $product->product_model_id;
        $this->imei                     = $product->imei ?? '';
        $this->serial_number            = $product->serial_number ?? '';
        $this->condition                = $product->productModel->condition?->value ?? '';
        $this->state                    = $product->state->value;
        $this->location                 = $product->location->value;
        $this->defects                  = $product->defects ?? '';
        $this->purchase_price           = $product->purchase_price;
        $this->client_price             = $product->client_price;
        $this->reseller_price           = $product->reseller_price;
        $this->purchase_date            = $product->purchase_date?->format('Y-m-d') ?? '';
        $this->supplier_id              = $product->supplier_id;
        $this->notes                    = $product->notes ?? '';

        // Sauvegarder les prix originaux pour détecter le changement
        $this->original_purchase_price  = $product->purchase_price;
        $this->original_client_price    = $product->client_price;
        $this->original_reseller_price  = $product->reseller_price;
    }

    #[On('open-condition-modal')]
    public function openConditionModal(): void
    {
        $this->showConditionModal = true;
    }

    public function pricesChanged(): bool
    {
        return $this->purchase_price !== $this->original_purchase_price
            || $this->client_price   !== $this->original_client_price
            || $this->reseller_price !== $this->original_reseller_price;
    }

    // Intercepter le changement de condition
    public function updatedCondition(string $value): void
    {
        $currentModel = ProductModel::find($this->product_model_id);
        if (!$currentModel) return;

        // Si la valeur est identique à ce que le modèle a déjà → stop
        // (couvre aussi le cas du "retour en arrière" qu'on set nous-mêmes)
        if ($currentModel->condition?->value === $value) return;

        // Chercher un modèle similaire avec la nouvelle condition
        $similar = ProductModel::where('name', $currentModel->name)
            ->where('brand_id', $currentModel->brand_id)
            ->where('category', $currentModel->category->value)
            ->where('condition', $value)
            ->when($currentModel->storage_gb, fn($q) => $q->where('storage_gb', $currentModel->storage_gb))
            ->where('is_active', true)
            ->first();

        if ($similar) {
            $this->product_model_id = $similar->id;
            $this->condition        = $value;
            $this->success("Modèle mis à jour : {$similar->full_name}");
        } else {
            $this->pendingCondition = $value;

            $this->similarModels = ProductModel::where('name', $currentModel->name)
                ->where('brand_id', $currentModel->brand_id)
                ->where('is_active', true)
                ->where('id', '!=', $currentModel->id)
                ->get()
                ->map(fn($m) => ['id' => $m->id, 'name' => $m->display_label])
                ->toArray();

            // ⚠️ Remettre la condition à l'ancienne valeur APRÈS avoir
            // sauvegardé pendingCondition — et SANS ouvrir la modal encore
            $this->condition = $currentModel->condition?->value ?? '';

            // Ouvrir la modal au prochain tick via dispatch
            $this->dispatch('open-condition-modal');
        }
    }

    // L'utilisateur choisit un modèle existant dans la modal
    public function applySelectedModel(): void
    {
        $this->validate(['suggestedModelId' => 'required|exists:product_models,id']);

        $model = ProductModel::find($this->suggestedModelId);
        $this->product_model_id   = $model->id;
        $this->condition          = $model->condition?->value ?? $this->pendingCondition;
        $this->showConditionModal = false;
        $this->pendingCondition   = '';   // ← ajouter
        $this->suggestedModelId   = null; // ← ajouter
        $this->success("Modèle sélectionné : {$model->full_name}");
    }

    // L'utilisateur veut créer un nouveau modèle
    public function createSimilarModel(): void
    {
        $currentModel = ProductModel::find($this->product_model_id);

        // Vérifier une dernière fois qu'il n'existe pas déjà
        $existing = ProductModel::where('name', $currentModel->name)
            ->where('brand_id', $currentModel->brand_id)
            ->where('category', $currentModel->category->value)
            ->where('condition', $this->pendingCondition)
            ->when($currentModel->storage_gb, fn($q) => $q->where('storage_gb', $currentModel->storage_gb))
            ->where('is_active', true)
            ->first();

        if ($existing) {
            $this->product_model_id   = $existing->id;
            $this->condition          = $this->pendingCondition;
            $this->showConditionModal = false;
            $this->success("Modèle existant trouvé et sélectionné : {$existing->full_name}");
            return;
        }

        $newModel = $currentModel->replicate();
        $newModel->condition      = $this->pendingCondition;
        $newModel->quantity_stock = 0;
        $newModel->quantity_sold  = 0;
        $newModel->save();

        $this->product_model_id   = $newModel->id;
        $this->condition          = $this->pendingCondition;
        $this->showConditionModal = false;
        $this->success("Nouveau modèle créé : {$newModel->full_name}");
    }

    public function cancelConditionChange(): void
    {
        $this->showConditionModal = false;
        $this->pendingCondition   = '';
        $this->suggestedModelId   = null;
        // condition est déjà revenue à l'ancienne valeur dans updatedCondition()
    }

    protected function rules(): array
    {
        return [
            'product_model_id'    => 'required|exists:product_models,id',
            'imei'                => 'nullable|string|unique:products,imei,' . $this->product->id,
            'serial_number'       => 'nullable|string|unique:products,serial_number,' . $this->product->id,
            'state'               => 'required|in:' . implode(',', array_column(ProductState::cases(), 'value')),
            'location'            => 'required|in:' . implode(',', array_column(ProductLocation::cases(), 'value')),
            'condition'           => 'required|in:' . implode(',', array_column(ProductCondition::cases(), 'value')),
            'purchase_price'      => 'required|numeric|min:0',
            'client_price'        => 'required|numeric|min:0',
            'reseller_price'      => 'required|numeric|min:0',
            'purchase_date'       => 'required|date',
            'supplier_id'         => 'nullable|exists:suppliers,id',
            'price_change_reason' => $this->pricesChanged() ? 'required|string|min:3' : 'nullable',
        ];
    }

    protected $messages = [
        'product_model_id.required'    => 'Le modèle est obligatoire.',
        'condition.required'           => 'La condition est obligatoire.',
        'state.required'               => 'L\'état est obligatoire.',
        'location.required'            => 'La localisation est obligatoire.',
        'purchase_price.required'      => 'Le prix d\'achat est obligatoire.',
        'client_price.required'        => 'Le prix client est obligatoire.',
        'reseller_price.required'      => 'Le prix revendeur est obligatoire.',
        'purchase_date.required'       => 'La date d\'achat est obligatoire.',
        'price_change_reason.required' => 'Veuillez indiquer la raison du changement de prix.',
        'imei.unique'                  => 'Cet IMEI est déjà utilisé.',
        'serial_number.unique'         => 'Ce numéro de série est déjà utilisé.',
    ];

    public function save(ProductService $service): void
    {
        abort_if($this->product->fresh()->state->value === 'sold', 403);

        $this->validate();

        // Mettre à jour la condition sur le ProductModel
        // $this->product->productModel->update([
        //     'condition' => $this->condition,
        // ]);

        // Mettre à jour le Product (sans condition)
        $service->update($this->product, [
            'product_model_id' => $this->product_model_id,
            'imei'             => $this->imei ?: null,
            'serial_number'    => $this->serial_number ?: null,
            'state'            => $this->state,
            'location'         => $this->location,
            'defects'          => $this->defects ?: null,
            'purchase_price'   => $this->purchase_price,
            'client_price'     => $this->client_price,
            'reseller_price'   => $this->reseller_price,
            'purchase_date'    => $this->purchase_date,
            'supplier_id'      => $this->supplier_id,
            'notes'            => $this->notes ?: null,
            'price_change_reason' => $this->price_change_reason ?: null,
        ]);

        $this->success('Produit mis à jour.');
        $this->redirect(route('products.show', $this->product->id), navigate: true);
    }

    public function render()
    {
        $productModels = ProductModel::with('brand')
            ->where('is_active', true)
            ->when(!request()->user()->isAdmin(), fn($q) => $q->where('category', '!=', 'sextoys'))
            ->orderBy('name')
            ->get()
            ->map(fn($m) => ['id' => $m->id, 'name' => $m->full_name]);

        $suppliers = Supplier::active()->orderBy('name')->get()
            ->map(fn($s) => ['id' => $s->id, 'name' => $s->name]);

        return view('livewire.products.edit', [
            'productModels' => $productModels,
            'suppliers'     => $suppliers,
            'conditions'    => ProductCondition::cases(),
            'states'        => ProductState::cases(),
            'locations'     => ProductLocation::cases(),
        ])->layout('layouts.app', ['title' => 'Modifier — ' . $this->product->identifier]);
    }
}
