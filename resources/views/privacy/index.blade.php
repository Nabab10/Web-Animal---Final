@extends('layouts.index')

@section('title', 'Règles de Confidentialité - Bovin')

@section('content')
<div class="card card-xl-stretch mb-xl-8">
    <div class="card-header border-0 pt-5">
        <h3 class="card-title align-items-start flex-column">
            <span class="card-label fw-bold fs-3 mb-1">Règles de Confidentialité</span>
            <span class="text-muted mt-1 fw-semibold fs-7">Dernière mise à jour : {{ date('d/m/Y') }}</span>
        </h3>
    </div>
    <div class="card-body py-3">
        <div class="privacy-content">
            <div class="alert alert-info mb-8">
                <div class="d-flex align-items-center">
                    <i class="bi bi-shield-check fs-2 me-3"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Application d'entreprise privée</h5>
                        <p class="mb-0">
                            Cette application Bovin est une solution privée destinée exclusivement aux utilisateurs 
                            autorisés et pré-approuvés. L'accès n'est pas public et est contrôlé par l'administration.
                        </p>
                    </div>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">1. Introduction</h4>
                <p class="text-gray-700 mb-4">
                    L'application Bovin est une plateforme de gestion privée développée pour les besoins spécifiques 
                    de notre organisation. Cette politique de confidentialité s'applique aux utilisateurs autorisés 
                    ayant reçu un accès formel à l'application dans le cadre de leurs activités professionnelles.
                </p>
                <p class="text-gray-700 mb-4">
                    Contrairement aux applications publiques, notre plateforme n'est pas disponible sur les stores 
                    publics et son accès est strictement réservé aux membres autorisés de notre organisation.
                </p>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">2. Informations que nous collectons</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        En tant qu'application d'entreprise privée, nous collectons uniquement les informations 
                        professionnelles nécessaires à l'exercice de vos fonctions au sein de notre organisation.
                    </p>
                    <h5 class="fw-semibold text-gray-800 mb-3">2.1 Informations professionnelles</h5>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Nom, prénom et coordonnées professionnelles</li>
                        <li class="mb-2">• Poste et rôle au sein de l'organisation</li>
                        <li class="mb-2">• Identifiants d'accès professionnels</li>
                        <li class="mb-2">• Permissions et habilitations spécifiques</li>
                    </ul>

                    <h5 class="fw-semibold text-gray-800 mb-3">2.2 Données de l'application</h5>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Informations sur les fermes et exploitations</li>
                        <li class="mb-2">• Données des bovins (identification, santé, performances)</li>
                        <li class="mb-2">• Historique des traitements et vaccinations</li>
                        <li class="mb-2">• Données environnementales et zootechniques</li>
                    </ul>

                    <h5 class="fw-semibold text-gray-800 mb-3">2.3 Informations techniques et de sécurité</h5>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Logs de connexion et d'activité professionnelles</li>
                        <li class="mb-2">• Informations techniques pour le support et maintenance</li>
                        <li class="mb-2">• Données d'utilisation pour l'optimisation interne</li>
                        <li class="mb-2">• Informations de sécurité et de traçabilité</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">3. Utilisation des informations dans un contexte professionnel</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Vos informations sont utilisées exclusivement dans le cadre de vos activités professionnelles 
                        et pour les besoins opérationnels de notre organisation :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Gestion des opérations d'élevage et suivi des bovins</li>
                        <li class="mb-2">• Coordination interne et partage d'informations professionnelles</li>
                        <li class="mb-2">• Sécurité des accès et traçabilité des actions</li>
                        <li class="mb-2">• Support technique et maintenance de la plateforme</li>
                        <li class="mb-2">• Conformité réglementaire et reporting interne</li>
                        <li class="mb-2">• Amélioration continue des outils de travail</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">4. Partage des informations en interne</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        En tant qu'application d'entreprise, vos informations sont partagées uniquement 
                        avec les membres autorisés de notre organisation ayant un besoin professionnel légitime :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Avec les collaborateurs selon les permissions définies</li>
                        <li class="mb-2">• Avec la direction pour la supervision et reporting</li>
                        <li class="mb-2">• Avec les services techniques pour maintenance et support</li>
                        <li class="mb-2">• Avec les autorités en cas d'obligation légale ou réglementaire</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        <strong>Important :</strong> Aucune donnée n'est partagée avec des tiers externes 
                        non autorisés ou utilisée à des fins commerciales externes à l'organisation.
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">5. Sécurité des données d'entreprise</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        En tant qu'application professionnelle, nous appliquons des mesures de sécurité renforcées 
                        adaptées au contexte d'entreprise pour protéger vos informations professionnelles :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Chiffrement de bout en bout des données sensibles</li>
                        <li class="mb-2">• Contrôle d'accès basé sur les rôles professionnelles</li>
                        <li class="mb-2">• Sauvegardes sécurisées et plan de continuité</li>
                        <li class="mb-2">• Audit et traçabilité complète des accès</li>
                        <li class="mb-2">• Infrastructure hébergée en environnement contrôlé</li>
                    </ul>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">6. Vos droits en contexte professionnel</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Dans le cadre de votre relation professionnelle avec notre organisation, vous disposez 
                        des droits suivants concernant vos données professionnelles :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Droit d'accès aux données vous concernant</li>
                        <li class="mb-2">• Droit de rectification des informations inexactes</li>
                        <li class="mb-2">• Droit de suppression (sous réserve des obligations légales et contractuelles)</li>
                        <li class="mb-2">• Droit de limitation du traitement (selon les contraintes opérationnelles)</li>
                        <li class="mb-2">• Droit à la portabilité (dans la mesure du possible)</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        <strong>Note :</strong> Certains droits peuvent être limités en raison des obligations 
                        légales, contractuelles et des nécessités opérationnelles de l'organisation.
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">7. Conservation des données professionnelles</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Vos données professionnelles sont conservées selon les durées requises par :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Les obligations légales et réglementaires (fiscal, social, etc.)</li>
                        <li class="mb-2">• Les besoins opérationnels de l'organisation</li>
                        <li class="mb-2">• La durée de votre relation contractuelle avec nous</li>
                        <li class="mb-2">• Les exigences de traçabilité et d'audit</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        Les données sont supprimées ou anonymisées dès que possible après l'expiration 
                        de ces délais de conservation.
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">8. Modifications de cette politique</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Cette politique peut être modifiée pour s'adapter aux évolutions réglementaires, 
                        technologiques ou organisationnelles. Les modifications seront communiquées :
                    </p>
                    <ul class="list-unstyled text-gray-700 mb-4">
                        <li class="mb-2">• Par notification interne dans l'application</li>
                        <li class="mb-2">• Par e-mail professionnel</li>
                        <li class="mb-2">• Lors des réunions d'équipe si nécessaire</li>
                    </ul>
                    <p class="text-gray-700 mb-4">
                        La date de dernière mise à jour est toujours visible en haut de cette page.
                    </p>
                </div>
            </div>

            <div class="mb-8">
                <h4 class="fw-bold text-dark mb-4">9. Contact interne</h4>
                <div class="ms-4">
                    <p class="text-gray-700 mb-4">
                        Pour toute question concernant cette politique ou pour exercer vos droits, 
                        veuillez nous contacter : <strong>support@ecosyn.io</strong>
                    </p>
                  
                </div>
            </div>

            <div class="alert alert-warning">
                <div class="d-flex align-items-center">
                    <i class="bi bi-exclamation-triangle fs-2 me-3"></i>
                    <div>
                        <h5 class="alert-heading mb-2">Note importante sur l'accès</h5>
                        <p class="mb-0">
                            Cette application est strictement réservée aux employés et collaborateurs autorisés 
                            de notre organisation. Toute utilisation non autorisée est interdite et passible 
                            de sanctions disciplinaires.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
