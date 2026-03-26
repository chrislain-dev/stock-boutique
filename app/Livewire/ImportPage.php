<?php

namespace App\Livewire;

use App\Services\ImportProcessorService;
use Livewire\Component;
use Livewire\WithFileUploads;

class ImportPage extends Component
{
    use WithFileUploads;

    // ── Upload ─────────────────────────────────────────────────────────────
    public ?object $file       = null;
    public string  $importType = 'product_model'; // type sélectionné

    // ── Étapes : 'idle' | 'analyzing' | 'review' | 'importing' | 'done' ──
    public string $step = 'idle';

    // ── Résultats de l'analyse ─────────────────────────────────────────────
    public array  $analysisRows    = [];
    public array  $summary         = ['ok' => 0, 'warnings' => 0, 'errors' => 0];
    public bool   $importable      = false;
    public ?string $analysisError  = null;

    // ── Suggestions : l'utilisateur valide/refuse chaque suggestion ────────
    // Format : [ rowIndex => [ field => bool (true = accepté) ], ... ]
    public array $suggestionChoices = [];

    // ── Résultat final ─────────────────────────────────────────────────────
    public int   $importedCount = 0;
    public array $importFailed  = [];

    // ──────────────────────────────────────────────────────────────────────
    public function updatedFile(): void
    {
        $this->resetAnalysis();
    }

    public function updatedImportType(): void
    {
        $this->resetAnalysis();
        $this->file = null;
    }

    /**
     * Lance l'analyse du fichier uploadé.
     */
    public function analyze(ImportProcessorService $processor): void
    {
        $this->validate([
            'file'       => 'required|file|mimes:xlsx,xls|max:10240',
            'importType' => 'required|in:product_model,product,reseller,supplier',
        ]);

        $this->step          = 'analyzing';
        $this->analysisError = null;

        try {
            $path   = $this->file->getRealPath();
            $result = $processor->analyze($path, $this->importType);

            if (isset($result['error'])) {
                $this->analysisError = $result['error'];
                $this->step          = 'idle';
                return;
            }

            $this->analysisRows = $result['rows'];
            $this->summary      = $result['summary'];
            $this->importable   = $result['importable'];

            // Initialiser les choix de suggestions (tout accepté par défaut)
            $this->suggestionChoices = [];
            foreach ($this->analysisRows as $rowIdx => $row) {
                if ($row['status'] === 'warning') {
                    foreach ($row['suggestions'] as $suggIdx => $suggestion) {
                        $this->suggestionChoices[$rowIdx][$suggestion['field']] = true;
                    }
                }
            }

            $this->step = 'review';
        } catch (\Throwable $e) {
            $this->analysisError = 'Erreur lors de l\'analyse : ' . $e->getMessage();
            $this->step          = 'idle';
        }
    }

    /**
     * Accepte ou refuse une suggestion fuzzy.
     */
    public function toggleSuggestion(int $rowIdx, string $field, bool $accepted): void
    {
        $this->suggestionChoices[$rowIdx][$field] = $accepted;
    }

    /**
     * Lance l'import final avec les corrections confirmées.
     */
    public function import(ImportProcessorService $processor): void
    {
        $this->step = 'importing';

        // Construire les lignes finales avec les corrections acceptées
        $confirmedRows = [];
        foreach ($this->analysisRows as $rowIdx => $row) {
            $confirmedRow = $row;
            $confirmedRow['accepted_suggestions'] = [];

            foreach ($row['suggestions'] ?? [] as $suggestion) {
                $field    = $suggestion['field'];
                $accepted = $this->suggestionChoices[$rowIdx][$field] ?? true;

                if ($accepted) {
                    $confirmedRow['accepted_suggestions'][$field] = $suggestion['suggestion'];
                }
            }

            $confirmedRows[] = $confirmedRow;
        }

        $result = $processor->import($confirmedRows, $this->importType);

        $this->importedCount = $result['imported'];
        $this->importFailed  = $result['failed'];
        $this->step          = 'done';
    }

    /**
     * Remet tout à zéro pour un nouvel import.
     */
    public function resetForm(): void
    {
        $this->file             = null;
        $this->step             = 'idle';
        $this->analysisRows     = [];
        $this->summary          = ['ok' => 0, 'warnings' => 0, 'errors' => 0];
        $this->importable       = false;
        $this->analysisError    = null;
        $this->suggestionChoices = [];
        $this->importedCount    = 0;
        $this->importFailed     = [];
    }

    private function resetAnalysis(): void
    {
        $this->step             = 'idle';
        $this->analysisRows     = [];
        $this->summary          = ['ok' => 0, 'warnings' => 0, 'errors' => 0];
        $this->importable       = false;
        $this->analysisError    = null;
        $this->suggestionChoices = [];
    }

    public function render(): \Illuminate\View\View
    {
        return view('livewire.import-page')
            ->layout('layouts.app', ['title' => 'Import de données']);
    }
}
