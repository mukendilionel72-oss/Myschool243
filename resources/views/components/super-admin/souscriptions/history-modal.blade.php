{{-- resources/views/components/super-admin/souscriptions/history-modal.blade.php --}}
<div style="max-height: 500px; overflow-y: auto;">
    <div class="table-responsive">
        <table class="table table-sm table-hover">
            <thead class="table-light sticky-top bg-white">
                <tr>
                    <th style="min-width: 120px;">Date</th>
                    <th style="min-width: 100px;">Action</th>
                    <th style="min-width: 100px;">Ancien plan</th>
                    <th style="min-width: 100px;">Nouveau plan</th>
                    <th style="min-width: 100px;">Utilisateur</th>
                    <th style="min-width: 200px;">Motif / Détails</th>
                </tr>
            </thead>
            <tbody>
                @forelse($historique as $item)
                <tr>
                    <td class="text-nowrap">{{ \Carbon\Carbon::parse($item->date_action)->format('d/m/Y H:i') }}</td>
                    <td>
                        @php
                            $actionColors = [
                                'suspension' => 'warning',
                                'reprise' => 'success',
                                'resiliation' => 'danger',
                                'changement_plan' => 'info',
                                'renouvellement' => 'primary',
                                'paiement' => 'success',
                                'prolongation' => 'success',
                                'activation' => 'success',
                                'creation' => 'secondary'
                            ];
                            $actionLabels = [
                                'suspension' => '⏸️ Suspendue',
                                'reprise' => '▶️ Réactivée',
                                'resiliation' => '⚠️ Résiliée',
                                'changement_plan' => '🔄 Plan changé',
                                'renouvellement' => '📅 Renouvelée',
                                'paiement' => '💰 Paiement',
                                'prolongation' => '📅 Prolongée',
                                'activation' => '✅ Activée',
                                'creation' => '🆕 Créée'
                            ];
                            $color = $actionColors[$item->action] ?? 'secondary';
                            $label = $actionLabels[$item->action] ?? ucfirst($item->action);
                        @endphp
                        <span class="badge bg-soft-{{ $color }} text-{{ $color }}">
                            {{ $label }}
                        </span>
                    </td>
                    <td>
                        @if($item->ancienPlan)
                            {{ $item->ancienPlan->nom_plan }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($item->nouveauPlan)
                            {{ $item->nouveauPlan->nom_plan }}
                        @else
                            <span class="text-muted">-</span>
                        @endif
                    </td>
                    <td>
                        @if($item->utilisateur)
                            {{ $item->utilisateur->username }}
                        @else
                            <span class="text-muted">Système</span>
                        @endif
                    </td>
                    <td class="text-wrap" style="max-width: 300px;">
                        {{ $item->motif ?? '-' }}
                        @if($item->details)
                            @php
                                $details = is_array($item->details) ? $item->details : json_decode($item->details, true);
                            @endphp
                            @if($details && isset($details['montant']))
                                <br><small class="text-muted">💰 {{ number_format($details['montant'], 0, ',', ' ') }} {{ $souscription->devise->code ?? 'CDF' }}</small>
                            @endif
                            @if($details && isset($details['nombre_mois']))
                                <br><small class="text-muted">📅 +{{ $details['nombre_mois'] }} mois</small>
                            @endif
                            @if($details && isset($details['ancienne_date_fin']) && isset($details['nouvelle_date_fin']))
                                <br><small class="text-muted">📅 {{ \Carbon\Carbon::parse($details['ancienne_date_fin'])->format('d/m/Y') }} → {{ \Carbon\Carbon::parse($details['nouvelle_date_fin'])->format('d/m/Y') }}</small>
                            @endif
                        @endif
                    </td>
                </tr>
                @empty
                <tr>
                    <td colspan="6" class="text-center py-4">
                        <div class="text-muted">
                            <i class="feather-info fs-40 mb-2 d-block"></i>
                            <p>Aucun historique trouvé pour cette souscription.</p>
                        </div>
                    </td>
                </tr>
                @endforelse
            </tbody>
        </table>
    </div>

    @if($historique->hasPages())
        <div class="mt-3 d-flex justify-content-center">
            {{ $historique->links('pagination::bootstrap-5') }}
        </div>
    @endif
</div>