<?php

namespace App\Console\Commands;

use App\Models\Souscription;
use App\Models\Utilisateur;
use App\Models\Etablissement;
use App\Models\Plateforme;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Facades\Log;
use Carbon\Carbon;

class CheckSubscriptionsExpiry extends Command
{
    protected $signature = 'subscriptions:check-expiry
                            {--force : Forcer l\'exécution même si déjà exécutée aujourd\'hui}';
    protected $description = 'Vérifie les souscriptions expirées et envoie des rappels';

    const NOTIFICATION_SEUILS = [30, 15, 7, 3, 1];
    const SEUIL_BLOCAGE_RETARD = 30; // Jours de retard avant blocage

    public function handle()
    {
        $this->info('🔍 Début de la vérification des souscriptions...');
        Log::info('🔍 CRON: Début de la vérification des souscriptions', [
            'execution_time' => now(),
            'force' => $this->option('force')
        ]);

        $stats = [
            'expired' => 0,
            'blocked' => 0,
            'reminders_sent' => 0,
            'expiry_warnings' => 0,
            'payments_processed' => 0,
            'errors' => 0
        ];

        try {
            $stats['expired'] = $this->handleExpiredSubscriptions();
            $stats['expiry_warnings'] = $this->handleExpiringSoonSubscriptions();
            $reminderStats = $this->handleOverdueInvoices();
            $stats['reminders_sent'] = $reminderStats['reminders_sent'];
            $stats['blocked'] = $reminderStats['blocked'];
            $stats['payments_processed'] = $this->handlePendingPayments();

            $this->displayResults($stats);
            $this->logResults($stats);

        } catch (\Exception $e) {
            $this->error('❌ Erreur lors de l\'exécution du cron: ' . $e->getMessage());
            Log::error('❌ CRON: Erreur lors de l\'exécution', [
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            $stats['errors'] = 1;
        }

        return 0;
    }

    private function handleExpiredSubscriptions(): int
    {
        $count = 0;
        $today = Carbon::today();
        
        $expiredSubscriptions = Souscription::with(['etablissement', 'plan', 'devise'])
            ->where(function($q) use ($today) {
                $q->where('statut', 'active')
                  ->whereDate('date_fin', '<=', $today);
            })
            ->orWhere(function($q) {
                $q->where('statut', 'expiree')
                  ->whereHas('etablissement', function($sub) {
                      $sub->where('active', true);
                  });
            })
            ->get();

        $this->info("📅 Souscriptions à traiter: " . $expiredSubscriptions->count());

        foreach ($expiredSubscriptions as $sub) {
            $this->info("   - {$sub->numero_souscription} | {$sub->etablissement->nom} | statut: {$sub->statut} | fin: {$sub->date_fin->format('d/m/Y')} | etab_actif: " . ($sub->etablissement->active ? '✅ OUI' : '❌ NON'));
        }

        foreach ($expiredSubscriptions as $souscription) {
            try {
                DB::transaction(function () use ($souscription, &$count) {
                    $etablissement = $souscription->etablissement;
                    
                    if (!$etablissement) {
                        $this->error("   ❌ Établissement non trouvé pour souscription {$souscription->id}");
                        return;
                    }
                    
                    if ($souscription->statut !== 'expiree') {
                        $souscription->update([
                            'statut' => 'expiree',
                            'auto_renouvellement' => false,
                        ]);
                        $this->info("   📝 Souscription mise à jour: {$souscription->numero_souscription} -> expiree");
                    } else {
                        $this->info("   📝 Souscription déjà expirée: {$souscription->numero_souscription}");
                    }
                    
                    if ($etablissement->active) {
                        $etablissement->update(['active' => false]);
                        $this->info("   🏫 Établissement désactivé: {$etablissement->nom}");
                    } else {
                        $this->info("   🏫 Établissement déjà désactivé: {$etablissement->nom}");
                    }
                    
                    $utilisateursBloques = Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                        $q->where('etablissement_id', $etablissement->id);
                    })->where('actif', true)->update(['actif' => false]);
                    $this->info("   👥 Utilisateurs désactivés: {$utilisateursBloques}");
                    
                    $sessionsSupprimees = DB::table('sessions')
                        ->whereIn('user_id', function($q) use ($etablissement) {
                            $q->select('utilisateurs.id')
                                ->from('utilisateurs')
                                ->join('personnes', 'utilisateurs.personne_id', '=', 'personnes.id')
                                ->where('personnes.etablissement_id', $etablissement->id);
                        })
                        ->delete();
                    $this->info("   🔌 Sessions supprimées: {$sessionsSupprimees}");
                    
                    $this->sendExpirationEmail($etablissement, $souscription);
                    
                    $count++;
                    $this->info("   ✅ Traitement terminé avec succès: {$etablissement->nom}");
                    
                });
                
            } catch (\Exception $e) {
                $this->error("   ❌ Erreur pour souscription {$souscription->id}: " . $e->getMessage());
                Log::error("CRON: Erreur expiration souscription", [
                    'souscription_id' => $souscription->id,
                    'error' => $e->getMessage()
                ]);
            }
        }
        
        return $count;
    }

    private function handleExpiringSoonSubscriptions(): int
    {
        $totalWarnings = 0;
        $today = Carbon::today();
        
        $this->info("📧 Vérification des souscriptions qui expirent bientôt...");
        
        foreach (self::NOTIFICATION_SEUILS as $seuilJours) {
            $targetDate = $today->copy()->addDays($seuilJours);
            
            $expiringSubscriptions = Souscription::with(['etablissement', 'plan', 'devise'])
                ->where('statut', 'active')
                ->whereDate('date_fin', $targetDate)
                ->get();
            
            if ($expiringSubscriptions->isNotEmpty()) {
                $this->info("📢 Souscriptions expirant dans {$seuilJours} jour(s): " . $expiringSubscriptions->count());
                
                foreach ($expiringSubscriptions as $souscription) {
                    try {
                        $this->sendExpiryWarningEmail($souscription->etablissement, $souscription, $seuilJours);
                        $totalWarnings++;
                        $this->info("   📧 Notification {$seuilJours} jours envoyée à: {$souscription->etablissement->email}");
                        
                    } catch (\Exception $e) {
                        $this->error("   ❌ Erreur notification pour {$souscription->etablissement->nom}: " . $e->getMessage());
                    }
                }
            }
        }
        
        return $totalWarnings;
    }

    private function handleOverdueInvoices(): array
    {
        $stats = ['reminders_sent' => 0, 'blocked' => 0];
        $today = Carbon::today();
        
        $overdueInvoices = DB::table('factures')
            ->join('souscriptions', 'factures.souscription_id', '=', 'souscriptions.id')
            ->join('etablissements', 'factures.etablissement_id', '=', 'etablissements.id')
            ->join('devises', 'souscriptions.devise_id', '=', 'devises.id')
            ->where('factures.statut_paiement', 'impayee')
            ->whereDate('factures.date_echeance', '<', $today)
            ->where('souscriptions.statut', 'active')
            ->select(
                'factures.*', 
                'souscriptions.*', 
                'etablissements.*', 
                'devises.code as devise_code',
                'factures.id as facture_id'
            )
            ->get();
        
        $this->info("💰 Factures impayées en retard: " . $overdueInvoices->count());
        
        foreach ($overdueInvoices as $invoice) {
            try {
                $souscription = Souscription::find($invoice->souscription_id);
                $etablissement = Etablissement::find($invoice->etablissement_id);
                $joursRetard = Carbon::parse($invoice->date_echeance)->diffInDays($today);
                
                $this->sendOverdueInvoiceReminder($etablissement, $souscription, $invoice, $joursRetard);
                $stats['reminders_sent']++;
                $this->info("   📧 Rappel envoyé: {$etablissement->nom} (retard: {$joursRetard}j)");
                
                if ($joursRetard > self::SEUIL_BLOCAGE_RETARD) {
                    $this->blockAccessForNonPayment($souscription, $etablissement);
                    $stats['blocked']++;
                    $this->info("   🔒 Blocage pour non-paiement: {$etablissement->nom} (retard: {$joursRetard}j)");
                }
                
            } catch (\Exception $e) {
                $this->error("   ❌ Erreur pour facture {$invoice->facture_id}: " . $e->getMessage());
            }
        }
        
        return $stats;
    }

    private function handlePendingPayments(): int
    {
        $count = 0;
        $timeout = Carbon::now()->subMinutes(30);
        
        $pendingPayments = DB::table('paiements_souscriptions')
            ->where('statut', 'en_attente')
            ->where('created_at', '<', $timeout)
            ->get();
        
        if ($pendingPayments->isNotEmpty()) {
            $this->info("⏰ Paiements en attente expirés: " . $pendingPayments->count());
            
            foreach ($pendingPayments as $payment) {
                DB::table('paiements_souscriptions')
                    ->where('id', $payment->id)
                    ->update([
                        'statut' => 'echoue',
                        'details' => json_encode([
                            'motif' => 'Timeout - Paiement non confirmé dans les 30 minutes',
                            'date_expiration' => now()
                        ])
                    ]);
                $count++;
            }
        }
        
        return $count;
    }

    private function blockAccessForNonPayment($souscription, $etablissement)
    {
        DB::transaction(function () use ($souscription, $etablissement) {
            $souscription->update([
                'statut' => 'suspendue',
                'motif_resiliation' => 'Non-paiement depuis plus de ' . self::SEUIL_BLOCAGE_RETARD . ' jours'
            ]);
            
            $etablissement->update(['active' => false]);
            
            Utilisateur::whereHas('personne', function($q) use ($etablissement) {
                $q->where('etablissement_id', $etablissement->id);
            })->update(['actif' => false]);
            
            DB::table('sessions')
                ->whereIn('user_id', function($q) use ($etablissement) {
                    $q->select('utilisateurs.id')
                        ->from('utilisateurs')
                        ->join('personnes', 'utilisateurs.personne_id', '=', 'personnes.id')
                        ->where('personnes.etablissement_id', $etablissement->id);
                })
                ->delete();
            
            $this->sendBlockedForNonPaymentEmail($etablissement, $souscription);
        });
    }

    // ==========================================
    // MÉTHODES D'ENVOI D'EMAILS - SANS ROUTES
    // ==========================================

    private function sendExpiryWarningEmail($etablissement, $souscription, $joursRestants)
    {
        try {
            $plateforme = Plateforme::first();
            
            // ✅ URL vers le dashboard ADMIN ÉCOLE
            $appUrl = env('APP_URL', 'http://myschool243.com');
            $adminDashboardUrl = $appUrl . '/admin/paiement-abonnement/index/' . $souscription->id;
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'jours_restants' => $joursRestants,
                'date_expiration' => $souscription->date_fin->format('d/m/Y'),
                'contact_url' => $adminDashboardUrl,
                'adminDashboardUrl' => $adminDashboardUrl,
                'support_email' => $plateforme->email_support ?? config('mail.from.address'),
                'prix_mensuel' => number_format($souscription->montant_souscrit, 0, ',', ' ') . ' ' . ($souscription->devise->code ?? 'CDF'),
                'plateforme' => $plateforme
            ];
            
            $subject = $joursRestants <= 3 
                ? '[URGENT] Votre abonnement expire dans ' . $joursRestants . ' jour(s)'
                : '[INFO] Votre abonnement expire dans ' . $joursRestants . ' jour(s)';
            
            Mail::send('components.super-admin.emails.subscription-expiring-soon', $data, function($message) use ($etablissement, $subject, $plateforme) {
                $message->to($etablissement->email)
                        ->subject($subject . ' - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info("✅ Email d'avertissement envoyé à: {$etablissement->email} ({$joursRestants} jours)");
            
        } catch (\Exception $e) {
            Log::error("❌ Erreur envoi email avertissement", ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendExpirationEmail($etablissement, $souscription)
    {
        try {
            $plateforme = Plateforme::first();
            
            $appUrl = env('APP_URL', 'http://myschool243.com');
            $contactUrl = $appUrl . '/super-admin/souscriptions';
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'date_expiration' => $souscription->date_fin->format('d/m/Y'),
                'contact_url' => $contactUrl,
                'support_email' => $plateforme->email_support ?? config('mail.from.address'),
                'prix_mensuel' => number_format($souscription->montant_souscrit, 0, ',', ' ') . ' ' . ($souscription->devise->code ?? 'CDF'),
                'plateforme' => $plateforme
            ];
            
            Mail::send('components.super-admin.emails.subscription-expired', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('[URGENT] Votre abonnement a expiré - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info("✅ Email d'expiration envoyé à: {$etablissement->email}");
            
        } catch (\Exception $e) {
            Log::error("❌ Erreur envoi email expiration", ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendOverdueInvoiceReminder($etablissement, $souscription, $facture, $joursRetard)
    {
        try {
            $plateforme = Plateforme::first();
            
            $appUrl = env('APP_URL', 'http://myschool243.com');
            $contactUrl = $appUrl . '/super-admin/souscriptions';
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'facture' => $facture,
                'jours_retard' => $joursRetard,
                'montant' => number_format($facture->montant_ttc, 0, ',', ' '),
                'devise' => $facture->devise_code ?? 'CDF',
                'date_echeance' => Carbon::parse($facture->date_echeance)->format('d/m/Y'),
                'contact_url' => $contactUrl,
                'support_email' => $plateforme->email_support ?? config('mail.from.address'),
                'plateforme' => $plateforme
            ];
            
            $subject = $joursRetard <= 7 
                ? '[RAPPEL] Facture impayée depuis ' . $joursRetard . ' jour(s)'
                : '[URGENT] Action requise - Facture impayée depuis ' . $joursRetard . ' jour(s)';
            
            Mail::send('components.super-admin.emails.invoice-overdue-reminder', $data, function($message) use ($etablissement, $subject, $plateforme) {
                $message->to($etablissement->email)
                        ->subject($subject . ' - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info("✅ Rappel facture impayée envoyé à: {$etablissement->email} (retard: {$joursRetard}j)");
        } catch (\Exception $e) {
            Log::error("❌ Erreur envoi rappel facture", ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function sendBlockedForNonPaymentEmail($etablissement, $souscription)
    {
        try {
            $plateforme = Plateforme::first();
            
            $appUrl = env('APP_URL', 'http://myschool243.com');
            $contactUrl = $appUrl . '/super-admin/souscriptions';
            
            $data = [
                'etablissement' => $etablissement,
                'souscription' => $souscription,
                'date_blocage' => now()->format('d/m/Y H:i'),
                'support_email' => $plateforme->email_support ?? config('mail.from.address'),
                'reactivation_url' => $contactUrl,
                'prix_mensuel' => number_format($souscription->montant_souscrit, 0, ',', ' ') . ' ' . ($souscription->devise->code ?? 'CDF'),
                'plateforme' => $plateforme
            ];
            
            Mail::send('components.super-admin.emails.account-blocked-nonpayment', $data, function($message) use ($etablissement, $plateforme) {
                $message->to($etablissement->email)
                        ->subject('[ACTION REQUISE] Votre compte a été bloqué - ' . ($plateforme->nom ?? config('app.name')));
            });
            
            Log::info("✅ Email de blocage pour non-paiement envoyé à: {$etablissement->email}");
        } catch (\Exception $e) {
            Log::error("❌ Erreur envoi email blocage", ['error' => $e->getMessage(), 'email' => $etablissement->email]);
        }
    }

    private function displayResults(array $stats)
    {
        $this->newLine();
        $this->info('==========================================');
        $this->info('📊 RÉSULTATS DE LA VÉRIFICATION');
        $this->info('==========================================');
        $this->info("✅ Souscriptions expirées et bloquées: {$stats['expired']}");
        $this->info("📧 Avertissements d'expiration envoyés: {$stats['expiry_warnings']}");
        $this->info("📧 Rappels de facture envoyés: {$stats['reminders_sent']}");
        $this->info("🔒 Établissements bloqués (non-paiement): {$stats['blocked']}");
        $this->info("⏰ Paiements en attente expirés: {$stats['payments_processed']}");
        if ($stats['errors'] > 0) {
            $this->error("❌ Erreurs rencontrées: {$stats['errors']}");
        }
        $this->info('==========================================');
    }

    private function logResults(array $stats)
    {
        Log::info('🔍 CRON: Fin de la vérification des souscriptions', [
            'expired' => $stats['expired'],
            'expiry_warnings' => $stats['expiry_warnings'],
            'reminders_sent' => $stats['reminders_sent'],
            'blocked' => $stats['blocked'],
            'payments_processed' => $stats['payments_processed'],
            'errors' => $stats['errors']
        ]);
    }
}