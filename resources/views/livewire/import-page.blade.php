<div class="min-h-screen p-6">

    {{-- EN-TÊTE --}}
    <div class="mb-8">
        <h1 class="text-3xl font-bold text-base-content flex items-center gap-3">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-8 h-8 text-primary">
                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                <polyline points="17 8 12 3 7 8"/>
                <line x1="12" y1="3" x2="12" y2="15"/>
            </svg>
            Import de données
        </h1>
        <p class="text-base-content/60 mt-1">
            Téléchargez un canvas Excel, remplissez-le hors-ligne, puis importez-le ici.
        </p>
    </div>

    {{-- SECTION DOWNLOAD --}}
    <div class="card bg-base-100 shadow-sm border border-base-300 mb-8">
        <div class="card-body">
            <h2 class="card-title text-lg mb-1">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-success">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="7 10 12 15 17 10"/>
                    <line x1="12" y1="15" x2="12" y2="3"/>
                </svg>
                Télécharger un canvas
            </h2>
            <p class="text-sm text-base-content/60 mb-5">
                Chaque canvas contient les colonnes de la table correspondante.
                Les colonnes avec <span class="badge badge-info badge-sm">▼ liste</span> sont pré-remplies avec vos données actuelles — utilisez les menus déroulants.
            </p>

            <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-4">

                <a href="{{ route('canvas.product-model') }}"
                   class="flex flex-col items-center gap-2 p-5 rounded-xl border-2 border-base-300 hover:border-primary hover:bg-primary/5 transition-all group cursor-pointer">
                    <div class="w-12 h-12 rounded-full bg-primary/10 flex items-center justify-center group-hover:bg-primary/20 transition-colors">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-6 h-6 text-primary">
                            <path d="M21 16V8a2 2 0 00-1-1.73l-7-4a2 2 0 00-2 0l-7 4A2 2 0 003 8v8a2 2 0 001 1.73l7 4a2 2 0 002 0l7-4A2 2 0 0021 16z"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-sm text-center">Modèles de produits</span>
                    <span class="text-xs text-base-content/50 text-center">Type de produit</span>
                    <span class="badge badge-primary badge-outline badge-sm mt-1">↓ Canvas Excel</span>
                </a>

                <a href="{{ route('canvas.product') }}"
                   class="flex flex-col items-center gap-2 p-5 rounded-xl border-2 border-base-300 hover:border-secondary hover:bg-secondary/5 transition-all group cursor-pointer">
                    <div class="w-12 h-12 rounded-full bg-secondary/10 flex items-center justify-center group-hover:bg-secondary/20 transition-colors">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-6 h-6 text-secondary">
                            <rect x="5" y="2" width="14" height="20" rx="2"/>
                            <circle cx="12" cy="17" r="1"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-sm text-center">Products</span>
                    <span class="text-xs text-base-content/50 text-center">Unités en stock</span>
                    <span class="badge badge-secondary badge-outline badge-sm mt-1">↓ Canvas Excel</span>
                </a>

                <a href="{{ route('canvas.reseller') }}"
                   class="flex flex-col items-center gap-2 p-5 rounded-xl border-2 border-base-300 hover:border-accent hover:bg-accent/5 transition-all group cursor-pointer">
                    <div class="w-12 h-12 rounded-full bg-accent/10 flex items-center justify-center group-hover:bg-accent/20 transition-colors">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-6 h-6 text-accent">
                            <path d="M17 21v-2a4 4 0 00-4-4H5a4 4 0 00-4 4v2"/>
                            <circle cx="9" cy="7" r="4"/>
                            <path d="M23 21v-2a4 4 0 00-3-3.87M16 3.13a4 4 0 010 7.75"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-sm text-center">Revendeurs</span>
                    <span class="text-xs text-base-content/50 text-center">Collaborateurs</span>
                    <span class="badge badge-accent badge-outline badge-sm mt-1">↓ Canvas Excel</span>
                </a>

                <a href="{{ route('canvas.supplier') }}"
                   class="flex flex-col items-center gap-2 p-5 rounded-xl border-2 border-base-300 hover:border-warning hover:bg-warning/5 transition-all group cursor-pointer">
                    <div class="w-12 h-12 rounded-full bg-warning/10 flex items-center justify-center group-hover:bg-warning/20 transition-colors">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-6 h-6 text-warning">
                            <rect x="1" y="3" width="15" height="13"/>
                            <polygon points="16 8 20 8 23 11 23 16 16 16 16 8"/>
                            <circle cx="5.5" cy="18.5" r="2.5"/>
                            <circle cx="18.5" cy="18.5" r="2.5"/>
                        </svg>
                    </div>
                    <span class="font-semibold text-sm text-center">Fournisseurs</span>
                    <span class="text-xs text-base-content/50 text-center">Fournisseurs</span>
                    <span class="badge badge-warning badge-outline badge-sm mt-1">↓ Canvas Excel</span>
                </a>

            </div>
        </div>
    </div>

    {{-- SECTION IMPORT --}}
    <div class="card bg-base-100 shadow-sm border border-base-300">
        <div class="card-body">
            <h2 class="card-title text-lg mb-4">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-primary">
                    <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                    <polyline points="17 8 12 3 7 8"/>
                    <line x1="12" y1="3" x2="12" y2="15"/>
                </svg>
                Importer un fichier rempli
            </h2>

            @if($step === 'idle' || $step === 'analyzing')

                <div class="mb-5">
                    <label class="label"><span class="label-text font-medium">Type de données à importer</span></label>
                    <div class="flex flex-wrap gap-2 mt-5">
                        @foreach(['product_model' => 'Product Models', 'product' => 'Products', 'reseller' => 'Resellers', 'supplier' => 'Suppliers'] as $value => $label)
                            <label class="cursor-pointer m-2 md:m-1">
                                <input type="radio" wire:model.live="importType" value="{{ $value }}" class="sr-only peer" />
                                <span class="px-4 py-2 rounded-lg border-2 text-sm font-medium transition-all border-base-300 peer-checked:border-primary peer-checked:bg-primary/10 peer-checked:text-primary hover:border-base-400">
                                    {{ $label }}
                                </span>
                            </label>
                        @endforeach
                    </div>
                </div>

                <div
                    x-data="{
                        dragging: false,
                        handleDrop(e) {
                            this.dragging = false;
                            const file = e.dataTransfer.files[0];
                            if (!file) return;
                            const dt = new DataTransfer();
                            dt.items.add(file);
                            const input = document.getElementById('file-upload-input');
                            input.files = dt.files;
                            input.dispatchEvent(new Event('change', { bubbles: true }));
                        }
                    }"
                    @dragover.prevent="dragging = true"
                    @dragleave.prevent="dragging = false"
                    @drop.prevent="handleDrop($event)"
                    :class="dragging ? 'border-primary bg-primary/5 scale-[1.01]' : 'border-base-300'"
                    class="relative border-2 border-dashed rounded-2xl p-10 flex flex-col items-center gap-3 transition-all cursor-pointer hover:border-primary hover:bg-primary/5"
                    @click="$refs.fileInput.click()"
                >
                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-12 h-12 text-base-content/30">
                        <path d="M14 2H6a2 2 0 00-2 2v16a2 2 0 002 2h12a2 2 0 002-2V8z"/>
                        <polyline points="14 2 14 8 20 8"/>
                        <polyline points="12 18 12 12"/>
                        <polyline points="9 15 12 12 15 15"/>
                    </svg>

                    @if($file)
                        <p class="font-semibold text-success">{{ $file->getClientOriginalName() }}</p>
                        <p class="text-sm text-base-content/50">{{ number_format($file->getSize() / 1024, 1) }} Ko</p>
                    @else
                        <p class="font-semibold text-base-content/60">Déposez votre fichier ici</p>
                        <p class="text-sm text-base-content/40">ou cliquez pour parcourir — .xlsx uniquement</p>
                    @endif

                    <input id="file-upload-input" x-ref="fileInput" type="file" wire:model="file" accept=".xlsx,.xls" class="hidden" />
                </div>

                @error('file')
                    <p class="text-error text-sm mt-2 flex items-center gap-1">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4 shrink-0">
                            <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                        </svg>
                        {{ $message }}
                    </p>
                @enderror

                @if($analysisError)
                    <div class="alert alert-error mt-4">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 shrink-0">
                            <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                        </svg>
                        {{ $analysisError }}
                    </div>
                @endif

                <div class="mt-5 flex justify-end">
                    <button wire:click="analyze" wire:loading.attr="disabled" @disabled(!$file) class="btn btn-primary gap-2">
                        <span wire:loading wire:target="analyze" class="loading loading-spinner loading-sm"></span>
                        <svg wire:loading.remove wire:target="analyze" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4">
                            <circle cx="11" cy="11" r="8"/><line x1="21" y1="21" x2="16.65" y2="16.65"/>
                        </svg>
                        Analyser le fichier
                    </button>
                </div>

            @endif

            @if($step === 'review')

                <div class="flex flex-wrap gap-3 mb-6">
                    <div class="stat bg-success/10 rounded-xl p-4 flex-1 min-w-30">
                        <div class="stat-title text-xs text-success">Lignes OK</div>
                        <div class="stat-value text-2xl text-success">{{ $summary['ok'] }}</div>
                    </div>
                    <div class="stat bg-warning/10 rounded-xl p-4 flex-1 min-w-30">
                        <div class="stat-title text-xs text-warning">Suggestions</div>
                        <div class="stat-value text-2xl text-warning">{{ $summary['warnings'] }}</div>
                    </div>
                    <div class="stat bg-error/10 rounded-xl p-4 flex-1 min-w-30">
                        <div class="stat-title text-xs text-error">Erreurs bloquantes</div>
                        <div class="stat-value text-2xl text-error">{{ $summary['errors'] }}</div>
                    </div>
                </div>

                <div class="space-y-3 mb-6 max-h-130 overflow-y-auto pr-1">
                    @foreach($analysisRows as $rowIdx => $row)
                        <div class="rounded-xl border p-4 transition-all
                            {{ $row['status'] === 'ok'      ? 'border-success/30 bg-success/5' : '' }}
                            {{ $row['status'] === 'warning' ? 'border-warning/40 bg-warning/5' : '' }}
                            {{ $row['status'] === 'error'   ? 'border-error/40 bg-error/5'    : '' }}">

                            <div class="flex items-center gap-2 mb-2">
                                @if($row['status'] === 'ok')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-success shrink-0">
                                        <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                                    </svg>
                                    <span class="font-semibold text-sm text-success">Ligne {{ $row['row_number'] }} — OK</span>
                                @elseif($row['status'] === 'warning')
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-warning shrink-0">
                                        <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                        <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                                    </svg>
                                    <span class="font-semibold text-sm text-warning">Ligne {{ $row['row_number'] }} — Vérification requise</span>
                                @else
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 text-error shrink-0">
                                        <circle cx="12" cy="12" r="10"/><line x1="15" y1="9" x2="9" y2="15"/><line x1="9" y1="9" x2="15" y2="15"/>
                                    </svg>
                                    <span class="font-semibold text-sm text-error">Ligne {{ $row['row_number'] }} — Erreur bloquante</span>
                                @endif

                                @if(!empty($row['data']))
                                    <span class="text-xs text-base-content/40 ml-auto truncate max-w-50">
                                        {{ collect($row['data'])->first(fn($v) => !empty($v)) }}
                                    </span>
                                @endif
                            </div>

                            @foreach($row['issues'] as $issue)
                                <p class="text-sm text-error flex items-start gap-1 ml-7">
                                    <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4 mt-0.5 shrink-0">
                                        <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                                    </svg>
                                    {{ $issue }}
                                </p>
                            @endforeach

                            @foreach($row['suggestions'] as $suggestion)
                                <div class="ml-7 mt-2 rounded-lg bg-warning/10 border border-warning/30 p-3">
                                    <p class="text-sm font-medium mb-2">{{ $suggestion['message'] }}</p>
                                    <div class="flex gap-2 flex-wrap">
                                        <button wire:click="toggleSuggestion({{ $rowIdx }}, '{{ $suggestion['field'] }}', true)"
                                                class="btn btn-xs {{ ($suggestionChoices[$rowIdx][$suggestion['field']] ?? true) ? 'btn-success' : 'btn-ghost' }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3 h-3">
                                                <polyline points="20 6 9 17 4 12"/>
                                            </svg>
                                            Oui → « {{ $suggestion['suggestion'] }} »
                                        </button>
                                        <button wire:click="toggleSuggestion({{ $rowIdx }}, '{{ $suggestion['field'] }}', false)"
                                                class="btn btn-xs {{ !($suggestionChoices[$rowIdx][$suggestion['field']] ?? true) ? 'btn-error' : 'btn-ghost' }}">
                                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.5" class="w-3 h-3">
                                                <line x1="18" y1="6" x2="6" y2="18"/><line x1="6" y1="6" x2="18" y2="18"/>
                                            </svg>
                                            Non, garder « {{ $suggestion['input'] }} »
                                        </button>
                                    </div>
                                </div>
                            @endforeach

                        </div>
                    @endforeach
                </div>

                <div class="flex justify-between items-center">
                    <button wire:click="resetForm" class="btn btn-ghost gap-2">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4">
                            <line x1="19" y1="12" x2="5" y2="12"/><polyline points="12 19 5 12 12 5"/>
                        </svg>
                        Recommencer
                    </button>

                    @if($importable)
                        <button wire:click="import" wire:loading.attr="disabled" class="btn btn-primary gap-2">
                            <span wire:loading wire:target="import" class="loading loading-spinner loading-sm"></span>
                            <svg wire:loading.remove wire:target="import" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4">
                                <path d="M21 15v4a2 2 0 01-2 2H5a2 2 0 01-2-2v-4"/>
                                <polyline points="17 8 12 3 7 8"/><line x1="12" y1="3" x2="12" y2="15"/>
                            </svg>
                            Confirmer l'import
                            <span class="badge badge-primary-content badge-sm">{{ $summary['ok'] + $summary['warnings'] }} lignes</span>
                        </button>
                    @else
                        <div class="text-sm text-error flex items-center gap-1">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4 shrink-0">
                                <circle cx="12" cy="12" r="10"/><line x1="12" y1="8" x2="12" y2="12"/><line x1="12" y1="16" x2="12.01" y2="16"/>
                            </svg>
                            Aucune ligne importable — corrigez le fichier et réessayez.
                        </div>
                    @endif
                </div>

            @endif

            @if($step === 'importing')
                <div class="flex flex-col items-center gap-4 py-12">
                    <span class="loading loading-ring loading-lg text-primary"></span>
                    <p class="font-semibold text-base-content/70">Import en cours...</p>
                </div>
            @endif

            @if($step === 'done')
                <div class="text-center py-8">
                    @if($importedCount > 0)
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.5" class="w-16 h-16 text-success mx-auto mb-3">
                            <path d="M22 11.08V12a10 10 0 11-5.93-9.14"/><polyline points="22 4 12 14.01 9 11.01"/>
                        </svg>
                        <h3 class="text-2xl font-bold text-success">Import terminé !</h3>
                        <p class="text-base-content/60 mt-1"><strong>{{ $importedCount }}</strong> enregistrement(s) importé(s) avec succès.</p>
                    @endif

                    @if(count($importFailed) > 0)
                        <div class="alert alert-warning mt-4 text-left">
                            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-5 h-5 shrink-0">
                                <path d="M10.29 3.86L1.82 18a2 2 0 001.71 3h16.94a2 2 0 001.71-3L13.71 3.86a2 2 0 00-3.42 0z"/>
                                <line x1="12" y1="9" x2="12" y2="13"/><line x1="12" y1="17" x2="12.01" y2="17"/>
                            </svg>
                            <div>
                                <p class="font-semibold">{{ count($importFailed) }} ligne(s) échouée(s) :</p>
                                @foreach($importFailed as $fail)
                                    <p class="text-sm">Ligne {{ $fail['row'] }} : {{ $fail['error'] }}</p>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    <button wire:click="resetForm" class="btn btn-primary mt-6 gap-2">
                        <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.8" class="w-4 h-4">
                            <polyline points="1 4 1 10 7 10"/><path d="M3.51 15a9 9 0 102.13-9.36L1 10"/>
                        </svg>
                        Nouvel import
                    </button>
                </div>
            @endif

        </div>
    </div>

</div>
