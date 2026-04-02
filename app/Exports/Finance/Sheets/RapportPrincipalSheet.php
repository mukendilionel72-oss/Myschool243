<?php
// App/Exports/Finance/Sheets/RapportPrincipalSheet.php

namespace App\Exports\Finance\Sheets;

use Maatwebsite\Excel\Concerns\WithTitle;
use Maatwebsite\Excel\Concerns\WithEvents;
use Maatwebsite\Excel\Events\AfterSheet;
use PhpOffice\PhpSpreadsheet\Style\Alignment;
use PhpOffice\PhpSpreadsheet\Style\Border;
use PhpOffice\PhpSpreadsheet\Style\Fill;
use Illuminate\Support\Facades\Auth;
use App\Services\PaiementService; // ✅ Ajoutez ce use

class RapportPrincipalSheet implements WithTitle, WithEvents
{
    protected $paiements;
    protected $stats;
    protected $filters;
    protected $etablissement;
    protected $anneeScolaire;
    protected $numeroRapport;
    protected $paiementService; // ✅ Ajoutez cette propriété

    public function __construct($paiements, $stats, $filters, $etablissement, $anneeScolaire)
    {
        $this->paiements = $paiements;
        $this->stats = $stats;
        $this->filters = $filters;
        $this->etablissement = $etablissement;
        $this->anneeScolaire = $anneeScolaire;
        $this->numeroRapport = 'RFP-' . date('Y') . '-' . str_pad(rand(1, 9999), 4, '0', STR_PAD_LEFT);
        
        // ✅ Instanciez le service
        $this->paiementService = app(PaiementService::class);
    }

    public function title(): string
    {
        return '01_RAPPORT_FINANCIER';
    }

    public function registerEvents(): array
    {
        return [
            AfterSheet::class => function(AfterSheet $event) {
                $sheet = $event->sheet->getDelegate();
                
                // ============================================
                // CONFIGURATION DES COLONNES
                // ============================================
                $sheet->getColumnDimension('A')->setWidth(12);
                $sheet->getColumnDimension('B')->setWidth(30);
                $sheet->getColumnDimension('C')->setWidth(15);
                $sheet->getColumnDimension('D')->setWidth(30);
                $sheet->getColumnDimension('E')->setWidth(20);
                $sheet->getColumnDimension('F')->setWidth(15);
                $sheet->getColumnDimension('G')->setWidth(10);
                $sheet->getColumnDimension('H')->setWidth(15);
                $sheet->getColumnDimension('I')->setWidth(10);
                $sheet->getColumnDimension('J')->setWidth(15);
                
                // ============================================
                // TITRE PRINCIPAL
                // ============================================
                $sheet->mergeCells('A1:J1');
                $sheet->setCellValue('A1', 'RAPPORT FINANCIER DES PAIEMENTS FRAIS-SCOLAIRE');
                $sheet->getStyle('A1')->applyFromArray([
                    'font' => ['name' => 'Arial', 'size' => 16, 'bold' => true],
                    'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                ]);

                // ============================================
                // N° RAPPORT ET PÉRIODE
                // ============================================
                $sheet->setCellValue('A3', 'N° RAPPORT : ' . $this->numeroRapport);
                $sheet->getStyle('A3')->getFont()->setBold(true);
                
                $dateDebut = isset($this->filters['date_debut']) ? 
                    \Carbon\Carbon::parse($this->filters['date_debut'])->format('d/m/Y') : 
                    now()->startOfMonth()->format('d/m/Y');
                $dateFin = isset($this->filters['date_fin']) ? 
                    \Carbon\Carbon::parse($this->filters['date_fin'])->format('d/m/Y') : 
                    now()->endOfMonth()->format('d/m/Y');
                
                $sheet->mergeCells('F3:H3');
                $sheet->setCellValue('F3', 'PÉRIODE:');
                $sheet->getStyle('F3')->getFont()->setBold(true);
                $sheet->getStyle('F3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                
                $sheet->mergeCells('I3:J3');
                $sheet->setCellValue('I3', $dateDebut . ' - ' . $dateFin);
                $sheet->getStyle('I3')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                // ============================================
                // INFORMATIONS ÉTABLISSEMENT
                // ============================================
                $sheet->setCellValue('A4', 'ÉTABLISSEMENT:');
                $sheet->getStyle('A4')->getFont()->setBold(true);
                $sheet->mergeCells('B4:C4');
                $sheet->setCellValue('B4', $this->etablissement->nom ?? 'Complexe Scolaire Excellence');
                
                $sheet->setCellValue('D4', 'ANNÉE SCOLAIRE:');
                $sheet->getStyle('D4')->getFont()->setBold(true);
                $sheet->mergeCells('E4:E4');
                $sheet->setCellValue('E4', $this->anneeScolaire->annee ?? date('Y') . '-' . (date('Y')+1));
                
                $sheet->mergeCells('F4:H4');
                $sheet->setCellValue('F4', 'RESPONSABLE:');
                $sheet->getStyle('F4')->getFont()->setBold(true);
                $sheet->getStyle('F4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                
                $responsable = 'Agent financier';
                if (Auth::check()) {
                    $user = Auth::user();
                    if ($user->personne && $user->personne->nom_complet) {
                        $responsable = $user->personne->nom_complet;
                    } elseif ($user->name) {
                        $responsable = $user->name;
                    } elseif ($user->nom && $user->prenom) {
                        $responsable = $user->prenom . ' ' . $user->nom;
                    } elseif ($user->nom) {
                        $responsable = $user->nom;
                    } elseif ($user->username) {
                        $responsable = $user->username;
                    }
                }
                
                $sheet->mergeCells('I4:J4');
                $sheet->setCellValue('I4', $responsable);
                $sheet->getStyle('I4')->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);

                $sheet->setCellValue('A5', '');

                // ============================================
                // EN-TÊTE DU TABLEAU
                // ============================================
                $headers = ['Dernier Pmt', 'Élève', 'Matricule', 'Classe (Option)', 'Frais', 'Total Payé', 'Dev.', 'Reste', 'Nb Pmt', 'Statut'];
                $col = 'A';
                $rowHeader = 6;
                foreach ($headers as $header) {
                    $sheet->setCellValue($col . $rowHeader, $header);
                    $sheet->getStyle($col . $rowHeader)->applyFromArray([
                        'font' => ['bold' => true, 'size' => 10, 'color' => ['rgb' => 'FFFFFF']],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => '3454D1']
                        ],
                        'borders' => ['allBorders' => ['borderStyle' => Border::BORDER_THIN]],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER]
                    ]);
                    $col++;
                }

                // ============================================
                // UTILISER LE SERVICE POUR GROUPER LES PAIEMENTS
                // ============================================
                $row = 7;
                $totauxParDevise = [];
                $derniereLigne = $row;
                
                // ✅ Utilisation du service pour le regroupement
                $groupedPaiements = $this->paiementService->grouperPaiementsPourRapport(collect($this->paiements));
                
                foreach ($groupedPaiements as $paiement) {
                    $eleve = $paiement->eleve;
                    $frais = $paiement->frscolaire;
                    $totalPaye = $paiement->montant_paye;
                    $nbPaiements = $paiement->nombre_paiements ?? 1;
                    $devise = $paiement->devise->code ?? 'CDF';
                    $derniereDate = $paiement->date_paiement->format('d/m/Y');
                    
                    $resteAPayer = $paiement->reste_a_payer;
                    $statut = $paiement->statut;
                    
                    // Construction de la classe avec option
                    $classeBase = $eleve->classe->nom ?? 'N/A';
                    $optionNom = $eleve->classe->option->nom_option ?? '';
                    
                    $classeComplet = $classeBase;
                    if ($optionNom) {
                        $classeComplet .= ' - ' . $optionNom;
                    }
                    
                    $sheet->setCellValue('A' . $row, $derniereDate);
                    $sheet->setCellValue('B' . $row, $eleve->nom_complet ?? 'N/A');
                    $sheet->setCellValue('C' . $row, $eleve->matricule ?? 'N/A');
                    $sheet->setCellValue('D' . $row, $classeComplet);
                    $sheet->setCellValue('E' . $row, $frais->designation ?? 'Paiement libre');
                    $sheet->setCellValue('F' . $row, $totalPaye);
                    $sheet->setCellValue('G' . $row, $devise);
                    $sheet->setCellValue('H' . $row, $resteAPayer);
                    $sheet->setCellValue('I' . $row, $nbPaiements);
                    $sheet->setCellValue('J' . $row, $statut);
                    
                    // Formatage des nombres
                    $sheet->getStyle('F' . $row)->getNumberFormat()->setFormatCode('#,##0');
                    $sheet->getStyle('H' . $row)->getNumberFormat()->setFormatCode('#,##0');
                    
                    // Couleur selon le statut
                    $statutColor = match($statut) {
                        'Complet' => 'FF28A745',
                        'Partiel' => 'FFFFC107',
                        'En retard' => 'FF6C757D',
                        default => 'FF17A2B8'
                    };
                    $sheet->getStyle('J' . $row)->getFont()->getColor()->setARGB($statutColor);
                    $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_CENTER);
                    
                    // Accumuler les totaux par devise
                    if (!isset($totauxParDevise[$devise])) {
                        $totauxParDevise[$devise] = 0;
                    }
                    $totauxParDevise[$devise] += $totalPaye;
                    
                    $sheet->getStyle('A' . $row . ':J' . $row)
                          ->getBorders()->getAllBorders()->setBorderStyle(Border::BORDER_THIN);
                    
                    $derniereLigne = $row;
                    $row++;
                }

                // ============================================
                // RÉCAPITULATIF PAR DEVISE
                // ============================================
                if ($groupedPaiements->count() > 0) {
                    $row++;
                    
                    $sheet->mergeCells('E' . $row . ':J' . $row);
                    $sheet->setCellValue('E' . $row, 'RÉCAPITULATIF PAR DEVISE');
                    $sheet->getStyle('E' . $row)->applyFromArray([
                        'font' => ['bold' => true, 'size' => 11],
                        'alignment' => ['horizontal' => Alignment::HORIZONTAL_CENTER],
                        'fill' => [
                            'fillType' => Fill::FILL_SOLID,
                            'startColor' => ['rgb' => 'E9ECEF']
                        ]
                    ]);
                    $derniereLigne = $row;
                    $row++;
                    
                    $devisesPresentes = array_keys($totauxParDevise);
                    
                    foreach ($devisesPresentes as $devise) {
                        $montant = $totauxParDevise[$devise] ?? 0;
                        
                        $sheet->setCellValue('E' . $row, 'Total ' . $devise . ' :');
                        $sheet->getStyle('E' . $row)->getFont()->setBold(true);
                        $sheet->getStyle('E' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_LEFT);
                        
                        $sheet->setCellValue('J' . $row, number_format($montant, 0, ',', ' ') . ' ' . $devise);
                        $sheet->getStyle('J' . $row)->getFont()->setBold(true);
                        $sheet->getStyle('J' . $row)->getAlignment()->setHorizontal(Alignment::HORIZONTAL_RIGHT);
                        
                        $sheet->getStyle('E' . $row . ':J' . $row)
                              ->getBorders()->getBottom()->setBorderStyle(Border::BORDER_DOTTED);
                        
                        $derniereLigne = $row;
                        $row++;
                    }
                }

                // ============================================
                // ZONE D'IMPRESSION
                // ============================================
                $derniereLigneReelle = $derniereLigne;
                $sheet->getPageSetup()->setPrintArea('A1:J' . $derniereLigneReelle);
                
                $sheet->getPageSetup()->setPaperSize(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::PAPERSIZE_A4);
                $sheet->getPageSetup()->setOrientation(\PhpOffice\PhpSpreadsheet\Worksheet\PageSetup::ORIENTATION_LANDSCAPE);
                $sheet->getPageSetup()->setFitToWidth(1);
                $sheet->getPageSetup()->setFitToHeight(0);
                $sheet->getPageSetup()->setHorizontalCentered(true);
                $sheet->getPageSetup()->setRowsToRepeatAtTopByStartAndEnd(6, 6);
                
                $sheet->getPageMargins()->setTop(0.5);
                $sheet->getPageMargins()->setRight(0.5);
                $sheet->getPageMargins()->setLeft(0.5);
                $sheet->getPageMargins()->setBottom(0.5);
            }
        ];
    }
}