<?php
// App/Exports/Finance/Sheets/FraisListeSheet.php

namespace App\Exports\Finance\Sheets;

use App\Models\Classe;
use App\Models\Devise;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class FraisListeSheet implements WithTitle, WithEvents
{
    protected $frais;
    protected $stats;
    protected $filters;
    protected $etablissement;
    protected $anneeScolaire;
    protected $numeroRapport;

    public function __construct($frais, $stats, $filters, $etablissement, $anneeScolaire)
    {
        $this->frais = $frais;
        $this->stats = $stats;
        $this->filters = $filters;
        $this->etablissement = $etablissement;
        $this->anneeScolaire = $anneeScolaire;
        $this->numeroRapport = 'FRX-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
    }

    /**
     * Récupérer le nom de l'utilisateur connecté via la table personne
     */
    private function getNomUtilisateur()
    {
        if (!Auth::check()) {
            return 'Agent financier';
        }
        
        $user = Auth::user();
        
        // ✅ Récupérer via la relation personne
        if ($user->personne && $user->personne->nom_complet) {
            return $user->personne->nom_complet;
        }
        
        // Fallback si pas de personne
        if ($user->name) {
            return $user->name;
        }
        
        if ($user->username) {
            return $user->username;
        }
        
        return 'Agent #' . Auth::id();
    }

    /**
     * Récupérer le nom de l'établissement
     */
    private function getNomEtablissement()
    {
        if ($this->etablissement && $this->etablissement->nom) {
            return $this->etablissement->nom;
        }
        
        // Si l'établissement n'est pas passé, essayer via l'utilisateur connecté
        if (Auth::check()) {
            $user = Auth::user();
            
            // Via la relation personne -> etablissement
            if ($user->personne && $user->personne->etablissement) {
                return $user->personne->etablissement->nom;
            }
            
            // Via la relation enseignant
            if ($user->enseignant && $user->enseignant->etablissement) {
                return $user->enseignant->etablissement->nom;
            }
        }
        
        return 'Complexe Scolaire Excellence';
    }

    public function title(): string
    {
        return '01_LISTE_FRAIS';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // ============================================
                // CONFIGURATION DES COLONNES
                // ============================================
                $sheet->getColumnDimension('A')->setWidth(30); // Désignation
                $sheet->getColumnDimension('B')->setWidth(12); // Montant
                $sheet->getColumnDimension('C')->setWidth(8);  // Devise
                $sheet->getColumnDimension('D')->setWidth(12); // Type
                $sheet->getColumnDimension('E')->setWidth(12); // Tranche
                $sheet->getColumnDimension('F')->setWidth(25); // Période
                $sheet->getColumnDimension('G')->setWidth(20); // Classe
                $sheet->getColumnDimension('H')->setWidth(10); // Oblig.
                $sheet->getColumnDimension('I')->setWidth(22); // Taux recouvrement
                
                // ============================================
                // 1. TITRE PRINCIPAL
                // ============================================
                $sheet->mergeCells('A1:I1');
                $sheet->setCellValue('A1', 'LISTE DES FRAIS SCOLAIRES');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 16, 'bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // ============================================
                // 2. INFORMATIONS GÉNÉRALES
                // ============================================
                $sheet->setCellValue('A3', 'N° RAPPORT : ' . $this->numeroRapport);
                $sheet->getStyle('A3')->getFont()->setBold(true);
                
                $sheet->setCellValue('D3', 'ÉTABLISSEMENT:');
                $sheet->getStyle('D3')->getFont()->setBold(true);
                $sheet->mergeCells('E3:F3');
                $sheet->setCellValue('E3', $this->getNomEtablissement());
                
                $sheet->setCellValue('G3', 'ANNÉE SCOLAIRE:');
                $sheet->getStyle('G3')->getFont()->setBold(true);
                $sheet->mergeCells('H3:I3');
                $sheet->setCellValue('H3', $this->anneeScolaire->annee ?? date('Y') . '-' . (date('Y')+1));

                // RESPONSABLE avec le nom complet depuis la table personne
                $sheet->setCellValue('A4', 'RESPONSABLE:');
                $sheet->getStyle('A4')->getFont()->setBold(true);
                $sheet->mergeCells('B4:I4');
                $sheet->setCellValue('B4', $this->getNomUtilisateur());

                // ============================================
                // 3. FILTRES APPLIQUÉS
                // ============================================
                $sheet->setCellValue('A5', 'FILTRES:');
                $sheet->getStyle('A5')->getFont()->setBold(true);
                
                $filtersText = [];
                if (!empty($this->filters['type_tranche'])) {
                    $filtersText[] = 'Tranche: ' . $this->filters['type_tranche'];
                }
                if (!empty($this->filters['classe_id'])) {
                    $classe = Classe::find($this->filters['classe_id']);
                    if ($classe) {
                        $classeNom = $classe->nom ?? '';
                        $sectionNom = $classe->section->nom_section ?? '';
                        $classeComplete = ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : $classeNom;
                        $filtersText[] = 'Classe: ' . $classeComplete;
                    }
                }
                if (isset($this->filters['obligatoire']) && $this->filters['obligatoire'] !== '') {
                    $filtersText[] = 'Obligatoire: ' . ($this->filters['obligatoire'] ? 'Oui' : 'Non');
                }
                if (!empty($this->filters['devise_id'])) {
                    $devise = Devise::find($this->filters['devise_id']);
                    if ($devise) {
                        $filtersText[] = 'Devise: ' . $devise->code;
                    }
                }
                
                $filterString = !empty($filtersText) ? implode(' | ', $filtersText) : 'Aucun filtre';
                $sheet->mergeCells('B5:I5');
                $sheet->setCellValue('B5', $filterString);
                $sheet->getStyle('B5')->getFont()->setItalic(true);

                // ============================================
                // 4. LIGNE VIDE
                // ============================================
                $sheet->setCellValue('A6', '');

                // ============================================
                // 5. EN-TÊTE DU TABLEAU PRINCIPAL
                // ============================================
                $headers = [
                    'Désignation', 'Montant', 'Devise', 'Type', 'Tranche', 
                    'Période', 'Classe', 'Oblig.', 'Taux recouvrement'
                ];
                $col = 'A';
                $rowHeader = 7;
                foreach ($headers as $header) {
                    $sheet->setCellValue($col . $rowHeader, $header);
                    $sheet->getStyle($col . $rowHeader)->applyFromArray([
                        'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '28A745']
                        ],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                    ]);
                    $col++;
                }

                // ============================================
                // 6. DONNÉES PRINCIPALES
                // ============================================
                $row = 8;
                $derniereLigneTableau = $row;
                $groupedByDevise = [];
                
                foreach ($this->frais as $frais) {
                    // Désignation
                    $sheet->setCellValue('A' . $row, $frais->designation);
                    
                    // Montant
                    $sheet->setCellValue('B' . $row, $frais->montant);
                    $sheet->getStyle('B' . $row)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle('B' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    
                    // Devise
                    $deviseCode = $frais->devise->code ?? 'CDF';
                    $sheet->setCellValue('C' . $row, $deviseCode);
                    $sheet->getStyle('C' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    
                    // Type
                    $type = ucfirst($frais->type ?? '');
                    $sheet->setCellValue('D' . $row, $type);
                    $sheet->getStyle('D' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    
                    // Tranche
                    $tranche = '';
                    if ($frais->type_tranche) {
                        $tranche = ucfirst(str_replace('tranche', 'Tranche ', $frais->type_tranche));
                    }
                    $sheet->setCellValue('E' . $row, $tranche);
                    $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    
                    // Période
                    $periodeText = '';
                    if ($frais->date_debut_tranche && $frais->date_fin_tranche) {
                        $dateDebut = Carbon::parse($frais->date_debut_tranche)->format('d/m');
                        $dateFin = Carbon::parse($frais->date_fin_tranche)->format('d/m/Y');
                        $periodeText = $dateDebut . ' - ' . $dateFin;
                        
                        $dateFinObj = Carbon::parse($frais->date_fin_tranche);
                        $now = Carbon::now();
                        $joursRestants = $dateFinObj->isFuture() ? (int) $now->diffInDays($dateFinObj) : 0;
                        
                        if ($joursRestants > 0) {
                            $periodeText .= "\n" . $joursRestants . ' jour(s)';
                        } elseif ($dateFinObj->isPast()) {
                            $periodeText .= "\nExpiré";
                        }
                    } else {
                        $periodeText = '-';
                    }
                    $sheet->setCellValue('F' . $row, $periodeText);
                    $sheet->getStyle('F' . $row)->getAlignment()->setWrapText(true);
                    
                    // Classe
                    $classeNom = $frais->classe->nom ?? '';
                    $sectionNom = $frais->classe->section->nom_section ?? '';
                    $classeComplete = ($classeNom && $sectionNom) ? $classeNom . ' ' . $sectionNom : ($classeNom ?: 'Toutes');
                    $sheet->setCellValue('G' . $row, $classeComplete);
                    
                    // Obligatoire
                    $obligatoire = $frais->obligatoire ? 'Oui' : 'Non';
                    $sheet->setCellValue('H' . $row, $obligatoire);
                    $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    
                    // Taux recouvrement avec nombre d'élèves payeurs
                    $statsFrais = $frais->stats_recouvrement ?? [];
                    $taux = $statsFrais['taux_recouvrement'] ?? 0;
                    $totalPaye = $statsFrais['total_paye'] ?? 0;
                    $totalAttendu = $statsFrais['total_attendu'] ?? $frais->montant;
                    $elevesPayeurs = $statsFrais['eleves_payeurs'] ?? 0;
                    
                    $tauxText = $taux . '%';
                    if ($elevesPayeurs > 0) {
                        $tauxText .= "\n" . $elevesPayeurs . ' / ' . number_format($frais->montant, 0, ',', ' ');
                    } elseif ($totalPaye > 0) {
                        $tauxText .= "\n" . number_format($totalPaye, 0, ',', ' ') . ' / ' . number_format($totalAttendu, 0, ',', ' ');
                    }
                    
                    $sheet->setCellValue('I' . $row, $tauxText);
                    $sheet->getStyle('I' . $row)->getAlignment()->setWrapText(true);
                    
                    $tauxColor = $taux >= 75 ? '28A745' : ($taux >= 50 ? 'FFC107' : ($taux > 0 ? 'DC3545' : '6C757D'));
                    $sheet->getStyle('I' . $row)->getFont()->getColor()->setARGB($tauxColor);
                    
                    // Bordures
                    $sheet->getStyle('A' . $row . ':I' . $row)
                          ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    
                    // Grouper pour le récapitulatif
                    if (!isset($groupedByDevise[$deviseCode])) {
                        $groupedByDevise[$deviseCode] = [
                            'nb_frais' => 0,
                            'montant_total' => 0
                        ];
                    }
                    $groupedByDevise[$deviseCode]['nb_frais']++;
                    $groupedByDevise[$deviseCode]['montant_total'] += $frais->montant;
                    
                    $derniereLigneTableau = $row;
                    $row++;
                }

                // ============================================
                // 7. RÉCAPITULATIF PAR DEVISE (G, H, I)
                // ============================================
                $row = $derniereLigneTableau + 3;
                
                // Titre RÉCAPITULATIF PAR DEVISE (fusion G,H,I et centré)
                $sheet->mergeCells('G' . $row . ':I' . $row);
                $sheet->setCellValue('G' . $row, 'RÉCAPITULATIF PAR DEVISE');
                $sheet->getStyle('G' . $row)->applyFromArray([
                    'font' => ['bold' => true, 'size' => 12],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                    'fill' => [
                        'fillType' => Fill::FILL_SOLID,
                        'startColor' => ['rgb' => 'E9ECEF']
                    ]
                ]);
                $row++;
                
                // En-têtes du tableau récapitulatif
                $sheet->setCellValue('G' . $row, 'Devise');
                $sheet->setCellValue('H' . $row, 'Nb Frais');
                $sheet->setCellValue('I' . $row, 'Montant Total');
                
                $sheet->getStyle('G' . $row . ':I' . $row)->applyFromArray([
                    'font' => ['bold' => true],
                    'borders' => [
                        'bottom' => ['borderStyle' => Border::BORDER_MEDIUM],
                        'top' => ['borderStyle' => Border::BORDER_THIN]
                    ]
                ]);
                
                // Alignements des en-têtes
                $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                $row++;
                
                // Données du récapitulatif
                foreach ($groupedByDevise as $devise => $data) {
                    $sheet->setCellValue('G' . $row, $devise);
                    $sheet->setCellValue('H' . $row, $data['nb_frais']);
                    $sheet->setCellValue('I' . $row, number_format($data['montant_total'], 0, ',', ' '));
                    
                    // Alignements
                    $sheet->getStyle('G' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                    $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    $sheet->getStyle('I' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                    
                    // Format nombre pour la colonne I
                    $sheet->getStyle('I' . $row)->getNumberFormat()->setFormatCode('#,##0');
                    
                    $row++;
                }
                
                // Date d'édition
                $row += 2;
                $sheet->mergeCells('H' . $row . ':I' . $row);
                $sheet->setCellValue('H' . $row, 'Édition: ' . now()->format('d/m/Y H:i:s'));
                $sheet->getStyle('H' . $row)->getFont()->setSize(9);
                $sheet->getStyle('H' . $row)->getFont()->setItalic(true);
                $sheet->getStyle('H' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);

                // ============================================
                // 8. ZONE D'IMPRESSION OPTIMISÉE
                // ============================================
                $derniereLigneReelle = $row;
                $sheet->getPageSetup()->setPrintArea('A1:I' . $derniereLigneReelle);
                
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setScale(85);
                $sheet->getPageSetup()->setHorizontalCentered(true);
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(7, 7);
                
                $sheet->getPageMargins()->setTop(0.3);
                $sheet->getPageMargins()->setRight(0.3);
                $sheet->getPageMargins()->setLeft(0.3);
                $sheet->getPageMargins()->setBottom(0.3);
            }
        ];
    }
}