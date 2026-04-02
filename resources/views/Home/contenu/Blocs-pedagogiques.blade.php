<!-- Blocs pédagogiques / Indicateurs dynamiques -->
<section class="feature-area pb-5">
    <div class="container">
        <div class="row">
            @auth
                @if($roleCode === 'SUPER_ADMIN')
                    {{-- SUPER ADMIN : Indicateurs globaux --}}
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Établissements</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['etablissements'] ?? 0 }}</h2>
                                <p>Écoles sur la plateforme</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Élèves</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['eleves'] ?? 0 }}</h2>
                                <p>Apprenants inscrits</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Enseignants</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['enseignants'] ?? 0 }}</h2>
                                <p>Éducateurs</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Parents</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['parents'] ?? 0 }}</h2>
                                <p>Comptes parents</p>
                            </div>
                        </div>
                    </div>

                @elseif($roleCode === 'ADMIN_ECOLE' || $roleCode === 'DIRECTION')
                    {{-- ADMIN ÉCOLE : Indicateurs de son établissement --}}
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Élèves</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['eleves'] ?? 0 }}</h2>
                                <p>Dans votre école</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Enseignants</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['enseignants'] ?? 0 }}</h2>
                                <p>Dans votre école</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Parents</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['parents'] ?? 0 }}</h2>
                                <p>Dans votre école</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-3">
                        <div class="single-feature">
                            <div class="title"><h4>Classes</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['classes'] ?? 0 }}</h2>
                                <p>Classes actives</p>
                            </div>
                        </div>
                    </div>

                @elseif($roleCode === 'ENSEIGNANT')
                    {{-- ENSEIGNANT --}}
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Mes classes</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['mes_classes'] ?? 0 }}</h2>
                                <p>Classes assignées</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Mes élèves</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['mes_eleves'] ?? 0 }}</h2>
                                <p>Élèves à charge</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Moyenne classe</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ number_format($indicateurs['moyenne_classe'] ?? 0, 1) }}/20</h2>
                                <p>Performance</p>
                            </div>
                        </div>
                    </div>

                @elseif($roleCode === 'ELEVE')
                    {{-- ÉLÈVE --}}
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Ma moyenne</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ number_format($indicateurs['moyenne_generale'] ?? 0, 1) }}/20</h2>
                                <p>Moyenne générale</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Mes notes</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['mes_notes'] ?? 0 }}</h2>
                                <p>Évaluations</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Absences</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['mes_absences'] ?? 0 }}</h2>
                                <p>Jours d'absence</p>
                            </div>
                        </div>
                    </div>

                @elseif($roleCode === 'PARENT')
                    {{-- PARENT --}}
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Mes enfants</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['mes_enfants'] ?? 0 }}</h2>
                                <p>Inscrits à l'école</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Paiements</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['paiements_effectues'] ?? 0 }}</h2>
                                <p>Effectués</p>
                            </div>
                        </div>
                    </div>
                    <div class="col-lg-4">
                        <div class="single-feature">
                            <div class="title"><h4>Réunions</h4></div>
                            <div class="desc-wrap">
                                <h2 style="font-size: 48px; font-weight: bold;">{{ $indicateurs['prochaines_reunions'] ?? 0 }}</h2>
                                <p>À venir</p>
                            </div>
                        </div>
                    </div>
                @endif

            @else
                {{-- NON CONNECTÉ : Présentation des cycles --}}
                <div class="col-lg-4">
                    <div class="single-feature">
                        <div class="title"><h4>Maternelle</h4></div>
                        <div class="desc-wrap">
                            <p>Éveil, socialisation et apprentissage par le jeu. Encadrement bienveillant.</p>
                            <a href="#">En savoir +</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-feature">
                        <div class="title"><h4>Primaire</h4></div>
                        <div class="desc-wrap">
                            <p>Lecture, écriture, calcul et ouverture sur le monde. Taux de réussite : 98%.</p>
                            <a href="#">En savoir +</a>
                        </div>
                    </div>
                </div>
                <div class="col-lg-4">
                    <div class="single-feature">
                        <div class="title"><h4>Secondaire</h4></div>
                        <div class="desc-wrap">
                            <p>Sections : Latin, Bio-Chimie, Math-Physique. Préparation à l'Exetat.</p>
                            <a href="#">En savoir +</a>
                        </div>
                    </div>
                </div>
            @endauth
        </div>
    </div>
</section>