<?php

namespace App\Observers;

use App\Models\Product;
use App\Services\ActivityLogService;

class ProductObserver
{
    public function created(Product $product): void
    {
        ActivityLogService::log(
            action: 'create',
            description: "Produit créé — " . ($product->imei ?? $product->serial_number ?? "ID {$product->id}"),
            model: $product,
        );
    }

    public function updated(Product $product): void
    {
        $dirty = $product->getDirty();
        unset($dirty['updated_at'], $dirty['updated_by']);
        if (empty($dirty)) return;

        // Normaliser les enums en string pour la sérialisation JSON
        $newValues = array_map(
            fn($v) => $v instanceof \BackedEnum ? $v->value : $v,
            $dirty
        );
        $oldValues = array_map(
            fn($v) => $v instanceof \BackedEnum ? $v->value : $v,
            array_intersect_key($product->getOriginal(), $dirty)
        );

        ActivityLogService::log(
            action: 'update',
            description: "Produit modifié — " . ($product->imei ?? $product->serial_number ?? "ID {$product->id}"),
            model: $product,
            oldValues: $oldValues,
            newValues: $newValues,
        );
    }

    public function deleted(Product $product): void
    {
        ActivityLogService::log(
            action: 'delete',
            description: "Produit supprimé — " . ($product->imei ?? $product->serial_number ?? "ID {$product->id}"),
            model: $product,
        );
    }
}
