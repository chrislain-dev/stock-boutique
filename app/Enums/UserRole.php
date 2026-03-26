<?php

namespace App\Enums;

enum UserRole: string
{
    case ADMIN   = 'admin';
    case VENDEUR = 'vendeur';
    case VENDEUR_SEXTOYS = 'vendeur_sextoys';

    public function label(): string
    {
        return match ($this) {
            self::ADMIN   => 'Administrateur',
            self::VENDEUR => 'Vendeur(se)',
            self::VENDEUR_SEXTOYS => 'Vendeur(se) Sextoys',
        };
    }

    public function canSeePurchasePrice(): bool
    {
        return $this === self::ADMIN || $this === self::VENDEUR_SEXTOYS || $this === self::VENDEUR;
    }

    public function canSeeProfit(): bool
    {
        return $this === self::ADMIN;
    }

    public function canCancelSale(): bool
    {
        return $this === self::ADMIN;
    }

    public function canAdjustStock(): bool
    {
        return $this === self::ADMIN || $this === self::VENDEUR_SEXTOYS || $this === self::VENDEUR;
    }

    public function canManageUsers(): bool
    {
        return $this === self::ADMIN;
    }
}
