<?php
// app/Console/Commands/GenerateAssiduiteReport.php

namespace App\Console\Commands;

use App\Models\Etablissement;
use App\Models\Classe;
use App\Models\Presence;
use App\Services\PresenceService;
use Barryvdh\DomPDF\Facade\Pdf;
use Carbon\Carbon;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Mail;

class GenerateAssiduiteReport extends Command
{
    /**
     * The name and signature of the console command.
     *
     * @var string
     */
    protected $signature = 'assiduite:report
                            {--etablissement= : ID de l\'établissement spécifique}
                            {--classe= : ID de la classe spécifique}
                            {--mois= : Mois spécifique (1-12)}
                            {--annee= : Année spécifique}
                            {--periode= : Période (mois|trimestre|semestre|annuel)}
                            {--format=pdf : Format du rapport (pdf|csv|json)}
                            {--email= : Email pour recevoir le rapport}
                            {--save : Sauvegarder le rapport sur le serveur}';

    /**
     * The console command description.
     *
     * @var string
     */
    protected $description = 'Génère un rapport d\'assiduité (PDF, CSV ou JSON)';

    protected PresenceService $presenceService;

    public function __construct(PresenceService $presenceService)
    {
        parent::__construct();
        $this->presenceService = $presenceService;
    }

    /**
     * Execute the console command.
     */
    public function handle()
    {
        $etablissementId = $this->option('etablissement');
        $classeId = $this->option('classe');
        $mois = $this->option('mois');
        $annee = $this->option('annee') ?? now()->year;
        $periode = $this->option('periode') ?? 'mois';
        $format = $this->option('format');
        $email = $this->option('email');
        $save = $this->option('save');

        $this->info("📊 Génération du rapport d'assiduité");
        $this->info("📅 Période: {$periode} - " . ($mois ? "Mois {$mois}/{$annee}" : $annee));
        $this->info("📄 Format: " . strtoupper($format));

        try {
            // Déterminer les dates
            $dates = $this->determinerDates($periode, $mois, $annee);
            
            if (!$dates) {
                $this->error("❌ Période invalide");
                return 1;
            }

            // Récupérer les établissements
            $etablissements = $etablissementId 
                ? Etablissement::where('id', $etablissementId)->get()
                : Etablissement::all();

            if ($etablissements->isEmpty()) {
                $this->error("❌ Aucun établissement trouvé");
                return 1;
            }

            $rapports = [];
            $progressBar = $this->output->createProgressBar($etablissements->count());
            $progressBar->start();

            foreach ($etablissements as $etablissement) {
                try {
                    // Générer le rapport pour l'établissement
                    $rapport = $this->genererRapportEtablissement($etablissement, $classeId, $dates);
                    
                    if ($rapport) {
                        $filename = $this->genererFichier($rapport, $etablissement, $format, $dates, $save);
                        
                        $rapports[] = [
                            'etablissement' => $etablissement->nom,
                            'filename' => $filename,
                            'path' => storage_path("app/reports/{$filename}")
                        ];

                        $this->newLine();
                        $this->info("✅ {$etablissement->nom}: {$filename}");
                    }

                } catch (\Exception $e) {
                    $this->error("\n❌ Erreur pour {$etablissement->nom}: " . $e->getMessage());
                    Log::error('Erreur génération rapport', [
                        'etablissement_id' => $etablissement->id,
                        'error' => $e->getMessage()
                    ]);
                }
                
                $progressBar->advance();
            }

            $progressBar->finish();
            $this->newLine(2);

            // Envoyer par email si demandé
            if ($email && !empty($rapports)) {
                $this->sendReportsByEmail($rapports, $email, $dates);
            }

            // Afficher le résumé
            $this->info("\n📊 RÉSUMÉ DES RAPPORTS GÉNÉRÉS");
            $this->table(
                ['Établissement', 'Fichier', 'Statut'],
                array_map(function($r) {
                    return [$r['etablissement'], $r['filename'], '✅ Généré'];
                }, $rapports)
            );

            Log::info('Rapports assiduité générés', [
                'total' => count($rapports),
                'format' => $format,
                'periode' => $dates
            ]);

        } catch (\Exception $e) {
            $this->error("❌ Erreur générale: " . $e->getMessage());
            Log::error('Erreur génération rapports', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return 1;
        }

        return 0;
    }

    /**
     * Déterminer les dates selon la période
     */
    private function determinerDates(string $periode, ?int $mois, int $annee): ?array
    {
        $now = Carbon::now();
        
        switch ($periode) {
            case 'mois':
                if (!$mois) {
                    $mois = $now->month;
                }
                $dateDebut = Carbon::create($annee, $mois, 1)->startOfMonth();
                $dateFin = Carbon::create($annee, $mois, 1)->endOfMonth();
                break;
                
            case 'trimestre':
                $trimestre = $now->quarter;
                $dateDebut = Carbon::create($annee, ($trimestre - 1) * 3 + 1, 1)->startOfMonth();
                $dateFin = Carbon::create($annee, $trimestre * 3, 1)->endOfMonth();
                break;
                
            case 'semestre':
                $semestre = $now->month <= 6 ? 1 : 2;
                if ($semestre == 1) {
                    $dateDebut = Carbon::create($annee, 1, 1)->startOfYear();
                    $dateFin = Carbon::create($annee, 6, 30)->endOfMonth();
                } else {
                    $dateDebut = Carbon::create($annee, 7, 1)->startOfMonth();
                    $dateFin = Carbon::create($annee, 12, 31)->endOfYear();
                }
                break;
                
            case 'annuel':
                $dateDebut = Carbon::create($annee, 1, 1)->startOfYear();
                $dateFin = Carbon::create($annee, 12, 31)->endOfYear();
                break;
                
            default:
                return null;
        }
        
        return [
            'debut' => $dateDebut->format('Y-m-d'),
            'fin' => $dateFin->format('Y-m-d'),
            'libelle' => $this->getPeriodeLibelle($periode, $mois, $annee)
        ];
    }

    /**
     * Générer le rapport pour un établissement
     */
    private function genererRapportEtablissement($etablissement, $classeId, array $dates): ?array
    {
        // Récupérer les classes
        $query = Classe::where('etablissement_id', $etablissement->id)
            ->where('active', true);
        
        if ($classeId) {
            $query->where('id', $classeId);
        }
        
        $classes = $query->get();
        
        if ($classes->isEmpty()) {
            return null;
        }

        $statistiquesClasses = [];
        $totalGeneral = [
            'total_presences' => 0,
            'presents' => 0,
            'absents' => 0,
            'retards' => 0,
            'taux_presence' => 0
        ];

        foreach ($classes as $classe) {
            $presences = Presence::where('classe_id', $classe->id)
                ->whereBetween('date_presence', [$dates['debut'], $dates['fin']])
                ->get();

            $total = $presences->count();
            $presents = $presences->where('statut', 'present')->count();
            $absents = $presences->where('est_absence', true)->count();
            $retards = $presences->where('statut', 'retard')->count();
            
            $taux = $total > 0 ? round(($presents / $total) * 100, 2) : 0;

            $statistiquesClasses[] = [
                'classe_id' => $classe->id,
                'classe_nom' => $classe->nom,
                'classe_nom_complet' => $this->getClasseNomComplet($classe),
                'total_eleves' => $this->getNbElevesClasse($classe->id),
                'total_presences' => $total,
                'presents' => $presents,
                'absents' => $absents,
                'retards' => $retards,
                'taux_presence' => $taux,
                'appreciation' => $this->getAppreciation($taux)
            ];

            $totalGeneral['total_presences'] += $total;
            $totalGeneral['presents'] += $presents;
            $totalGeneral['absents'] += $absents;
            $totalGeneral['retards'] += $retards;
        }

        // Calcul du taux général
        if ($totalGeneral['total_presences'] > 0) {
            $totalGeneral['taux_presence'] = round(($totalGeneral['presents'] / $totalGeneral['total_presences']) * 100, 2);
        }

        // Top 5 des meilleures classes
        usort($statistiquesClasses, function($a, $b) {
            return $b['taux_presence'] <=> $a['taux_presence'];
        });
        $topClasses = array_slice($statistiquesClasses, 0, 5);

        // Top 5 des pires classes
        $worstClasses = array_slice(array_reverse($statistiquesClasses), 0, 5);

        return [
            'etablissement' => [
                'id' => $etablissement->id,
                'nom' => $etablissement->nom,
                'sigle' => $etablissement->sigle,
                'adresse' => $etablissement->adresse,
                'telephone' => $etablissement->telephone,
                'email' => $etablissement->email,
            ],
            'periode' => $dates,
            'statistiques_classes' => $statistiquesClasses,
            'total_general' => $totalGeneral,
            'top_classes' => $topClasses,
            'worst_classes' => $worstClasses,
            'date_generation' => now()->format('d/m/Y H:i:s'),
            'generateur' => 'SchoolApp RDC'
        ];
    }

    /**
     * Générer le fichier selon le format
     */
    private function genererFichier(array $rapport, $etablissement, string $format, array $dates, bool $save): string
    {
        $filename = $this->getFilename($etablissement, $format, $dates);
        
        if ($format === 'pdf') {
            $content = $this->generatePDF($rapport);
        } elseif ($format === 'csv') {
            $content = $this->generateCSV($rapport);
        } else {
            $content = json_encode($rapport, JSON_PRETTY_PRINT | JSON_UNESCAPED_UNICODE);
        }

        if ($save) {
            $path = storage_path("app/reports/{$filename}");
            $this->ensureDirectoryExists(dirname($path));
            file_put_contents($path, $content);
        } else {
            // Stockage temporaire
            $path = storage_path("app/temp/{$filename}");
            $this->ensureDirectoryExists(dirname($path));
            file_put_contents($path, $content);
        }

        return $filename;
    }

    /**
     * Générer le PDF
     */
    private function generatePDF(array $rapport): string
    {
        $pdf = Pdf::loadView('pdf.assiduite-report', $rapport);
        $pdf->setPaper('A4', 'portrait');
        return $pdf->output();
    }

    /**
     * Générer le CSV
     */
    private function generateCSV(array $rapport): string
    {
        $handle = fopen('php://temp', 'w+');
        fwrite($handle, "\xEF\xBB\xBF"); // UTF-8 BOM

        // En-tête
        fputcsv($handle, ['RAPPORT D\'ASSIDUITÉ']);
        fputcsv($handle, ['Établissement', $rapport['etablissement']['nom']]);
        fputcsv($handle, ['Période', $rapport['periode']['libelle']]);
        fputcsv($handle, ['Date de génération', $rapport['date_generation']]);
        fputcsv($handle, []);

        // Statistiques générales
        fputcsv($handle, ['STATISTIQUES GÉNÉRALES']);
        fputcsv($handle, ['Total présences', $rapport['total_general']['total_presences']]);
        fputcsv($handle, ['Présents', $rapport['total_general']['presents']]);
        fputcsv($handle, ['Absents', $rapport['total_general']['absents']]);
        fputcsv($handle, ['Retards', $rapport['total_general']['retards']]);
        fputcsv($handle, ['Taux de présence', $rapport['total_general']['taux_presence'] . '%']);
        fputcsv($handle, []);

        // Détail par classe
        fputcsv($handle, ['DÉTAIL PAR CLASSE']);
        fputcsv($handle, [
            'Classe', 'Total Élèves', 'Total Présences', 'Présents', 
            'Absents', 'Retards', 'Taux', 'Appréciation'
        ]);

        foreach ($rapport['statistiques_classes'] as $classe) {
            fputcsv($handle, [
                $classe['classe_nom_complet'],
                $classe['total_eleves'],
                $classe['total_presences'],
                $classe['presents'],
                $classe['absents'],
                $classe['retards'],
                $classe['taux_presence'] . '%',
                $classe['appreciation']
            ]);
        }

        rewind($handle);
        $content = stream_get_contents($handle);
        fclose($handle);
        
        return $content;
    }

    /**
     * Envoyer les rapports par email
     */
    private function sendReportsByEmail(array $rapports, string $email, array $dates): void
    {
        try {
            $attachments = [];
            foreach ($rapports as $rapport) {
                $attachments[] = $rapport['path'];
            }

            Mail::send('emails.assiduite-report', [
                'dates' => $dates,
                'total_rapports' => count($rapports)
            ], function($message) use ($email, $attachments) {
                $message->to($email)
                        ->subject("Rapport d'assiduité - " . now()->format('d/m/Y'));
                
                foreach ($attachments as $attachment) {
                    $message->attach($attachment);
                }
            });

            $this->info("📧 Rapport envoyé à {$email}");

        } catch (\Exception $e) {
            $this->error("❌ Erreur envoi email: " . $e->getMessage());
            Log::error('Erreur envoi rapport email', [
                'email' => $email,
                'error' => $e->getMessage()
            ]);
        }
    }

    /**
     * Obtenir le nom du fichier
     */
    private function getFilename($etablissement, string $format, array $dates): string
    {
        $slug = strtolower(str_replace(' ', '_', $etablissement->nom));
        $date = now()->format('Ymd_His');
        return "rapport_assiduite_{$slug}_{$dates['libelle']}_{$date}.{$format}";
    }

    /**
     * Obtenir le libellé de la période
     */
    private function getPeriodeLibelle(string $periode, ?int $mois, int $annee): string
    {
        $moisNoms = [
            1 => 'Janvier', 2 => 'Février', 3 => 'Mars', 4 => 'Avril',
            5 => 'Mai', 6 => 'Juin', 7 => 'Juillet', 8 => 'Août',
            9 => 'Septembre', 10 => 'Octobre', 11 => 'Novembre', 12 => 'Décembre'
        ];

        switch ($periode) {
            case 'mois':
                return $moisNoms[$mois] . ' ' . $annee;
            case 'trimestre':
                $trimestre = ceil($mois / 3);
                return "T{$trimestre} {$annee}";
            case 'semestre':
                $semestre = $mois <= 6 ? 'S1' : 'S2';
                return "{$semestre} {$annee}";
            case 'annuel':
                return "Année {$annee}";
            default:
                return "Période inconnue";
        }
    }

    /**
     * Obtenir le nom complet de la classe
     */
    private function getClasseNomComplet($classe): string
    {
        if (!$classe) {
            return 'N/A';
        }
        
        $nomComplet = $classe->nom;
        
        if ($classe->section && $classe->section->nom_section) {
            $nomComplet .= ' ' . $classe->section->nom_section;
        }
        
        if ($classe->option && $classe->option->nom_option) {
            $nomComplet .= ' (' . $classe->option->nom_option . ')';
        }
        
        return $nomComplet;
    }

    /**
     * Obtenir le nombre d'élèves dans une classe
     */
    private function getNbElevesClasse(int $classeId): int
    {
        return \App\Models\Eleve::where('classe_actuelle_id', $classeId)
            ->where('statut', 'actif')
            ->count();
    }

    /**
     * Obtenir l'appréciation
     */
    private function getAppreciation(float $taux): string
    {
        if ($taux >= 90) return '🏆 Excellente';
        if ($taux >= 80) return '⭐ Très bonne';
        if ($taux >= 70) return '✅ Bonne';
        if ($taux >= 60) return '📈 Satisfaisante';
        if ($taux >= 50) return '⚠️ Passable';
        return '🔴 Insuffisante';
    }

    /**
     * S'assurer que le dossier existe
     */
    private function ensureDirectoryExists(string $path): void
    {
        if (!is_dir($path)) {
            mkdir($path, 0755, true);
        }
    }
}