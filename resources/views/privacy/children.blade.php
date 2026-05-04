@extends('layouts.index')

@section('title', 'Protection des Enfants - Bovin')

@section('content')
<div class="card card-xl-stretch mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Protection des Enfants</span>
            <span class="text-muted mt-1 fw-semibold fs-7">Politique pour les enfants de moins de 13 ans</span>
        </h3>
    </div>
    <div class="card-body py-3">
        <div class="privacy-content">
            <div class="alert alert-warning mb-8">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle fs-2 me-3"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Application d'entreprise privée</h5>
                        <p class="mb-0">
                            L'application Bovin est une solution professionnelle réservée aux employés 
                            et collaborateurs autorisés. Elle n'est pas destinée au grand public, 
                            et a fortiori pas aux enfants de moins de 13 ans.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">1. Contexte d'entreprise</h4>
                <p class="text-gray-700 mb-4">
                    L'application Bovin est une plateforme interne destinée exclusivement aux professionnels 
                    autorisés de notre organisation. Étant donné que l'accès est contrôlé et que les utilisateurs 
                    sont des employés ou collaborateurs identifiés, le risque d'exposition aux enfants est minimal.
                </p>
                <p class="text-gray-700 mb-4">
                    Cependant, nous maintenons cette politique par souci de conformité réglementaire 
                    et de transparence totale.
                </p>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">2. Absence de collecte d'enfants</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Étant donné le contexte professionnel de notre application :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Aucun enfant de moins de 13 ans ne peut créer de compte</li>
                        <li class="mb-2">• L'accès est réservé aux employés majeurs et autorisés</li>
                        <li class="mb-2">• Les comptes sont créés par l'administration uniquement</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        En cas de découverte accidentelle de données d'enfants, nous agirons immédiatement 
                        pour supprimer ces informations et renforcer les contrôles.
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">3. Contrôle d'accès professionnel</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Notre processus d'accès garantit que seuls des adultes autorisés peuvent utiliser l'application :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Les comptes sont créés par l'administration RH/IT</li>
                        <li class="mb-2">• Vérification de l'identité professionnelle obligatoire</li>
                        <li class="mb-2">• Les mineurs ne peuvent pas être employés dans notre organisation</li>
                        <li class="mb-2">• Contrôle continu des accès et permissions</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">4. Contact pour questions exceptionnelles</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Bien que notre contexte minimise les risques, si vous avez des questions concernant 
                        la protection des enfants ou si vous suspectez un accès non autorisé :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Contactez immédiatement notre service informatique</li>
                        <li class="mb-2">• Signalez tout accès suspect</li>
                        <li class="mb-2">• Nous procéderons à une investigation immédiate</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">5. Mesures de sécurité renforcées</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Notre infrastructure d'entreprise inclut des mesures de sécurité avancées :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Authentification multi-facteurs obligatoire</li>
                        <li class="mb-2">• Contrôle d'accès basé sur les rôles</li>
                        <li class="mb-2">• Audit complet des accès et activités</li>
                        <li class="mb-2">• Infrastructure sécurisée en interne</li>
                        <li class="mb-2">• Formation continue du personnel</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">6. Contenu professionnel spécialisé</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Le contenu de notre application est par nature technique et professionnel :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Données zootechniques et vétérinaires</li>
                        <li class="mb-2">• Informations de gestion d'élevage</li>
                        <li class="mb-2">• Outils de suivi et de reporting</li>
                        <li class="mb-2">• Terminologie professionnelle du secteur</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        Ce contenu n'est ni conçu ni approprié pour des enfants.
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">7. Sensibilisation interne</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Au sein de notre organisation, nous maintenons une sensibilisation continue :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Formations régulières sur la protection des données</li>
                        <li class="mb-2">• Politiques claires sur l'utilisation des outils professionnels</li>
                        <li class="mb-2">• Rappels périodiques sur les bonnes pratiques</li>
                        <li class="mb-2">• Support interne pour toute question ou préoccupation</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">8. Contact interne</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Pour toute question concernant cette politique ou pour signaler un problème :
                    </p>
                    <div class="bg-light p-4 rounded">
                        <p class="mb-2"><strong>Support</strong> <a href="mailto:support@ecosyn.io">support@ecosyn.io</a></p>
               
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">9. Mises à jour de la politique</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Cette politique est maintenue à jour pour refléter :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Les évolutions réglementaires</li>
                        <li class="mb-2">• Les changements organisationnels</li>
                        <li class="mb-2">• Les mises à jour technologiques</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        Les modifications sont communiquées en interne via les canaux habituels de l'organisation.
                    </p>
                </div>
            </div>

            <div class="alert alert-info">
                <div class="d-flex align-items-center">
                    <i class="bi bi-info-circle fs-2 me-3"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Politique principale</h5>
                        <p class="mb-0">
                            Pour consulter notre politique de confidentialité générale adaptée au contexte d'entreprise, 
                            <a href="{{ route('privacy.index') }}" class="fw-bold">cliquez ici</a>.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
