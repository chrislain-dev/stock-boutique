<?php

namespace App\Livewire\Sales;

use App\Models\Sale;
use Livewire\Component;

class Receipt extends Component
{
    public Sale $sale;

    public function mount(Sale $sale): void
    {
        $this->sale = $sale->load([
            'reseller',
            'createdBy',
            'items.productModel.brand',
            'items.product',
            'payments',
            'tradeInProduct.productModel',
        ]);
    }

    public function render()
    {
        $logoUrl = \App\Models\Setting::get('boutique.logo')
            ? asset('storage/' . \App\Models\Setting::get('boutique.logo'))
            : null;

        return view('livewire.sales.receipt', compact('sale', 'logoUrl'))->layout('layouts.receipt');
    }
}
