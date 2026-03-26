<?php

namespace App\Livewire\Products;

use App\Enums\ProductCategory;
use App\Enums\ProductCondition;
use App\Enums\ProductLocation;
use App\Enums\ProductState;
use App\Models\Product;
use Livewire\Component;
use Livewire\WithPagination;
use Mary\Traits\Toast;

class Index extends Component
{
    use WithPagination, Toast;

    public string $selectedState   = '';
    public string $search          = '';
    public string $filterCategory  = '';
    public string $filterCondition = '';
    public string $filterLocation  = '';
    public array $sortBy = ['column' => 'created_at', 'direction' => 'desc'];

    public bool $showDeleteModal = false;
    public ?int $deletingId      = null;

    public function updatedSearch(): void
    {
        $this->resetPage();
    }
    public function updatedFilterCategory(): void
    {
        $this->resetPage();
    }
    public function updatedFilterCondition(): void
    {
        $this->resetPage();
    }
    public function updatedFilterLocation(): void
    {
        $this->resetPage();
    }

    public function selectState(string $state): void
    {
        $this->selectedState = $state;
        $this->resetPage();
    }

    public function confirmDelete(int $id): void
    {
        $this->deletingId      = $id;
        $this->showDeleteModal = true;
    }

    public function delete(): void
    {
        $product = Product::findOrFail($this->deletingId);

        if ($product->state->value === 'sold') {
            $this->error('Impossible — ce produit a été vendu.');
            $this->showDeleteModal = false;
            return;
        }

        $product->delete();
        $this->success('Produit supprimé.');
        $this->showDeleteModal = false;
        $this->deletingId = null;
    }

    public function headers(): array
    {
        return [
            ['key' => 'model_name',   'label' => 'Modèle',       'sortable' => false],
            ['key' => 'identifier',   'label' => 'IMEI / Série',  'sortable' => false],
            ['key' => 'condition',    'label' => 'Condition',     'sortable' => false],
            ['key' => 'location',     'label' => 'Localisation',  'sortable' => true],
            ['key' => 'client_price', 'label' => 'Prix client',   'sortable' => true],
        ];
    }

    public function render()
    {
        // Compteurs par état
        $user = request()->user();

        $baseQuery = Product::query()
            ->when($user->isVendeurSextoys(), fn($q) => $q->whereHas(
                'productModel',
                fn($q) => $q->where('category', 'sextoys')
            ))
            ->when(!$user->isAdmin() && !$user->isVendeurSextoys(), fn($q) => $q->whereHas(
                'productModel',
                fn($q) => $q->where('category', '!=', 'sextoys')
            ));

        $stateCounts = (clone $baseQuery)
            ->selectRaw('state, count(*) as total')
            ->groupBy('state')
            ->pluck('total', 'state')
            ->toArray();

        $stateStats = [];
        if ($user->isAdmin()) {
            $stateStats = (clone $baseQuery)->selectRaw('
        state,
        SUM(purchase_price) as total_investment,
        SUM(client_price) as total_client_value,
        SUM(client_price - purchase_price) as total_margin
    ')
                ->groupBy('state')
                ->get()
                ->keyBy('state')
                ->toArray();
        }

        $user = request()->user();

        $categories = collect(ProductCategory::cases())
            ->when($user->isVendeurSextoys(), fn($c) => $c->filter(
                fn($cat) => $cat === ProductCategory::SEXTOYS
            ))
            ->when(!$user->isAdmin() && !$user->isVendeurSextoys(), fn($c) => $c->filter(
                fn($cat) => $cat !== ProductCategory::SEXTOYS
            ))
            ->values();

        $products = Product::with(['productModel.brand', 'supplier'])
            ->where(function ($q) {
                $q->whereNotNull('imei')
                    ->orWhereNotNull('serial_number')
                    ->orWhereHas('productModel', fn($q) => $q->where('is_serialized', false));
            })
            ->when($user->isVendeurSextoys(), fn($q) => $q->whereHas(
                'productModel',
                fn($q) => $q->where('category', 'sextoys')
            ))
            ->when(!$user->isAdmin() && !$user->isVendeurSextoys(), fn($q) => $q->whereHas(
                'productModel',
                fn($q) => $q->where('category', '!=', 'sextoys')
            ))
            ->when(
                $this->selectedState,
                fn($q) =>
                $q->where('state', $this->selectedState)
            )
            ->when(
                $this->search,
                fn($q) =>
                $q->where('imei', 'ilike', '%' . $this->search . '%')
                    ->orWhere('serial_number', 'ilike', '%' . $this->search . '%')
                    ->orWhereHas(
                        'productModel',
                        fn($q) =>
                        $q->where('name', 'ilike', '%' . $this->search . '%')
                    )
            )
            ->when(
                $this->filterCondition,
                fn($q) =>
                $q->whereHas(
                    'productModel',
                    fn($q) =>
                    $q->where('condition', $this->filterCondition)
                )
            )
            ->when(
                $this->filterLocation,
                fn($q) =>
                $q->where('location', $this->filterLocation)
            )
            ->when(
                $this->filterCategory,
                fn($q) =>
                $q->whereHas(
                    'productModel',
                    fn($q) =>
                    $q->where('category', $this->filterCategory)
                )
            )
            ->orderBy($this->sortBy['column'], $this->sortBy['direction'])
            ->paginate(20);

        return view('livewire.products.index', [
            'products'    => $products,
            'headers'     => $this->headers(),
            'states'      => ProductState::cases(),
            'stateCounts' => $stateCounts,
            'stateStats'  => $stateStats,
            'conditions'  => ProductCondition::cases(),
            'locations'   => ProductLocation::cases(),
            'categories'  => $categories,
        ])->layout('layouts.app', ['title' => 'Produits']);
    }
}
