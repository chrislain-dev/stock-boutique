<div>
    <x-mary-header title="Ajouter des produits" icon="o-plus-circle">
        <x-slot:actions>
            <x-mary-button label="Retour" icon="o-arrow-left" class="btn-ghost btn-sm"
                link="{{ route('products.index') }}" />
        </x-slot:actions>
    </x-mary-header>

    {{-- ── STEP 1 — Choix du mode ─────────────────────────── --}}
    @if (!$mode)
        <div class="max-w-4xl mx-auto mt-8">
            <div class="flex flex-col sm:flex-row gap-4 h-auto sm:h-56">

                {{-- Un seul produit — 1/3 --}}
                <div wire:click="$set('mode', 'single')" class="sm:w-1/3 cursor-pointer group">
                    <div
                        class="h-full flex flex-col items-center justify-center gap-4 px-6 py-8
                            bg-white border-2 border-gray-100 rounded-2xl shadow-sm
                            hover:border-gray-900 hover:shadow-md
                            transition-all duration-200">
                        <div
                            class="w-12 h-12 rounded-xl bg-gray-100 group-hover:bg-gray-900
                                flex items-center justify-center transition-colors duration-200 shrink-0">
                            <x-mary-icon name="o-device-phone-mobile"
                                class="w-6 h-6 text-gray-500 group-hover:text-white transition-colors duration-200" />
                        </div>
                        <div class="text-center">
                            <p class="font-semibold text-gray-900 text-sm">Un produit</p>
                            <p class="text-xs text-gray-400 mt-1 leading-relaxed">Saisir un seul IMEI manuellement</p>
                        </div>
                    </div>
                </div>

                {{-- Importer plusieurs — 2/3 --}}
                <a href="{{ route('import') }}" class="sm:w-2/3 group">
                    <div
                        class="h-full flex flex-col sm:flex-row items-center gap-6 px-8 py-8
                            bg-gray-900 border-2 border-gray-900 rounded-2xl shadow-sm
                            hover:bg-gray-800 hover:shadow-lg
                            transition-all duration-200">

                        {{-- Icône --}}
                        <div class="w-14 h-14 rounded-xl bg-white/10 flex items-center justify-center shrink-0">
                            <x-mary-icon name="o-arrow-up-tray" class="w-7 h-7 text-white" />
                        </div>

                        {{-- Texte --}}
                        <div class="text-center sm:text-left flex-1">
                            <p class="font-semibold text-white text-base">Importer plusieurs produits</p>
                            <p class="text-sm text-gray-400 mt-1 leading-relaxed">
                                Import CSV, liste d'IMEI en masse ou fichier Excel —
                                avec rapport d'erreurs et suggestions automatiques
                            </p>
                        </div>

                        {{-- Flèche --}}
                        <div
                            class="shrink-0 w-8 h-8 rounded-full bg-white/10 flex items-center justify-center
                                group-hover:bg-white/20 transition-colors">
                            <x-mary-icon name="o-arrow-right" class="w-4 h-4 text-white" />
                        </div>
                    </div>
                </a>

            </div>
        </div>

        {{-- ── STEP 2 — Formulaire selon le mode ──────────────── --}}
    @else
        {{-- Résultats import/bulk --}}
        @if ($showResults)
            <x-mary-card title="Rapport d'import" class="mb-6">
                @if (!empty($results['success']))
                    <div class="mb-4">
                        <p class="text-success font-semibold mb-2">✅ {{ count($results['success']) }} produit(s)
                            ajouté(s) :</p>
                        <div class="flex flex-wrap gap-2">
                            @foreach ($results['success'] as $imei)
                                <x-mary-badge value="{{ $imei }}" class="badge-success badge-sm font-mono" />
                            @endforeach
                        </div>
                    </div>
                @endif

                @if (!empty($results['errors']))
                    <div>
                        <p class="text-error font-semibold mb-2">❌ {{ count($results['errors']) }} erreur(s) :</p>
                        @foreach ($results['errors'] as $error)
                            <p class="text-sm text-error">• {{ $error }}</p>
                        @endforeach
                    </div>
                @endif

                <x-slot:actions>
                    <x-mary-button label="Voir les produits" icon="o-eye" class="btn-primary btn-sm"
                        link="{{ route('products.index') }}" />
                    <x-mary-button label="Ajouter d'autres" icon="o-plus" class="btn-ghost btn-sm"
                        wire:click="$set('showResults', false)" />
                </x-slot:actions>
            </x-mary-card>
        @endif

        <x-mary-form wire:submit="save">
            <div class="grid grid-cols-1 lg:grid-cols-3 gap-6">

                {{-- Colonne gauche — infos communes --}}
                <div class="lg:col-span-2 space-y-4">

                    {{-- Modèle --}}
                    <x-mary-card title="Informations produit">
                        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
                            <x-mary-select label="Modèle" wire:model.live="product_model_id" :options="$productModels"
                                placeholder="Choisir un modèle" class="md:col-span-2" searchable required />
                            @if ($product_model_id)
                                @php $selectedModel = $productModels->firstWhere('id', $product_model_id); @endphp
                                @if ($selectedModel)
                                    <div class="md:col-span-2 p-3 bg-base-200 rounded-lg text-sm">
                                        <span class="text-gray-500">Modèle sélectionné : </span>
                                        <span class="font-semibold">{{ $selectedModel['name'] }}</span>
                                    </div>
                                @endif
                            @endif
                            <x-mary-input label="Date d'achat" wire:model="purchase_date" type="date" required />
                            <x-mary-select label="Fournisseur" wire:model="supplier_id" :options="$suppliers"
                                placeholder="Choisir (optionnel)" />
                        </div>
                        <x-mary-textarea label="Défauts constatés" wire:model="defects"
                            placeholder="Laisser vide si aucun défaut" rows="2" />
                        <x-mary-textarea label="Notes" wire:model="notes" placeholder="Notes internes..."
                            rows="2" />
                    </x-mary-card>

                    @if (in_array($modelCategory, ['telephone', 'pc', 'tablet']))
                        <x-mary-card title="Identification">
                            <div class="grid grid-cols-1 gap-4">

                                {{-- Cas TELEPHONE : On demande l'IMEI --}}
                                @if ($modelCategory === 'telephone')
                                    <x-mary-input label="IMEI" wire:model="imei" placeholder="Ex: 358843000000000"
                                        icon="o-identification" hint="L'IMEI est obligatoire pour les téléphones"
                                        required />
                                @endif

                                {{-- Cas PC ou TABLETTE : On demande le Numéro de Série --}}
                                @if (in_array($modelCategory, ['pc', 'tablet']))
                                    <x-mary-input label="Numéro de série" wire:model="serial_number"
                                        placeholder="Ex: C02X1234JGH" icon="o-qr-code"
                                        hint="Le numéro de série est obligatoire pour ce type de produit" required />
                                @endif

                            </div>
                        </x-mary-card>
                    @endif
                </div>

                {{-- Colonne droite — prix --}}
                <div class="space-y-4">
                    <x-mary-card title="Prix">
                        <x-mary-input label="Prix d'achat" wire:model="purchase_price" type="number" min="0"
                            step="500" :hint="config('boutique.devise')" required />
                        <x-mary-input label="Prix client" wire:model="client_price" type="number" min="0"
                            step="500" :hint="config('boutique.devise')" required />
                        <x-mary-input label="Prix revendeur" wire:model="reseller_price" type="number" min="0"
                            step="500" :hint="config('boutique.devise')" required />
                        @if (auth()->user()->isAdmin() && $purchase_price > 0 && $client_price > 0)
                            <div class="mt-3 p-3 bg-base-200 rounded-lg">
                                <p class="text-xs text-gray-500">Marge client</p>
                                <p class="font-bold text-success">
                                    {{ number_format($client_price - $purchase_price, 0, ',', ' ') }}
                                    {{ config('boutique.devise_symbole') }}
                                    ({{ round((($client_price - $purchase_price) / $purchase_price) * 100, 1) }}%)
                                </p>
                            </div>
                        @endif
                    </x-mary-card>

                    {{-- Boutons --}}
                    <x-mary-card>
                        <x-mary-button label="Annuler" icon="o-x-mark" class="btn-ghost w-full mb-2"
                            wire:click="$set('mode', '')" />
                        <x-mary-button label="{{ $mode === 'single' ? 'Ajouter le produit' : 'Importer' }}"
                            icon="o-check" type="submit" class="btn-primary w-full" spinner="save" />
                    </x-mary-card>
                </div>

            </div>
        </x-mary-form>
    @endif

    {{-- Modal après sauvegarde --}}
    <x-mary-modal wire:model="showAfterSaveModal" title="Produit ajouté ✅">
        <p class="text-gray-600 mb-4">Que souhaitez-vous faire ?</p>
        <div class="flex flex-col gap-3">
            @if ($lastCreatedProductId)
                <x-mary-button label="Voir le détail du produit" icon="o-eye" class="btn-primary w-full"
                    wire:click="redirectToProduct" />
            @endif
            <x-mary-button label="Ajouter un autre produit" icon="o-plus" class="btn-outline w-full"
                wire:click="resetAfterSave" />
            <x-mary-button label="Retour à la liste" icon="o-list-bullet" class="btn-ghost w-full"
                wire:click="redirectToList" />
        </div>
    </x-mary-modal>

</div>
