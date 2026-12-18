# Dossier de Justification Rationnelle de la Stack Technique

> Livrable d'ingénierie logicielle — Étape 3 du flux de développement (Faisabilité & Architecture Technologique).

---

## 1. Démarche et Objectifs de Sélection

La sélection de la stack technologique de l'application **Blog des Lauréats** répond à une exigence de rationalité technique, d'efficacité de développement et de pérennité logicielle.
Chaque composant retenu a été évalué selon cinq critères directeurs :
- **Productivité & Vélocité :** Capacité à délivrer rapidement des fonctionnalités métier sans réinventer les briques de base.
- **Sécurité Native :** Protection robuste et intégrée contre les vulnérabilités web majeures (OWASP).
- **Simplicité & Maintenabilité :** Architecture lisible, facilitant la relecture et la maintenance à long terme.
- **Performance & Sobriété :** Empreinte système minimale, temps de réponse rapide et légèreté des transferts réseau.
- **Pérennité de l'Écosystème :** Communauté active, documentation exhaustive et support de long terme.

Le projet retient une application web monolithique rendue côté serveur. Cette approche est plus proportionnée au périmètre actuel qu'une architecture SPA ou distribuée : elle limite la complexité opérationnelle tout en laissant la possibilité d'ajouter progressivement des fonctionnalités.

---

## 2. Analyse Rationnelle Composant par Composant

### A. Framework Backend : Laravel 13 (PHP)
- **Rôle dans l'architecture :** Moteur applicatif central, routage HTTP, validation des entrées, logique métier et accès aux données.
- **Arguments de justification rationnelle :**
  - **Écosystème unifié et mature :** Laravel intègre nativement l'ensemble des modules indispensables (gestion des sessions, cache, files d'attente, envoi d'emails, hachage sécurisé).
  - **ORM Eloquent expressif :** Permet une modélisation orientée objet fluide des relations de données (Articles, Catégories, Utilisateurs) tout en protégeant automatiquement contre les injections SQL par requêtes préparées systématiques.
  - **Architecture 2 couches propre :** Découplage clair entre les contrôleurs HTTP minces et les classes de service métier, facilitant les tests unitaires et la réutilisabilité.
  - **Sécurité par défaut :** Protection CSRF automatique sur tous les formulaires, échappement XSS automatique dans le moteur de templates Blade.
- **Bénéfice direct pour le projet :** Réduction drastique du temps d'échafaudage technique et garantie d'une structure de code professionnelle et standardisée.

### B. Base de Données : MySQL
- **Rôle dans l'architecture :** Persistance des données relationnelles de l'application.
- **Arguments de justification rationnelle :**
  - **Conformité ACID éprouvée :** Garantit l'intégrité absolue des transactions lors de la création d'articles, de l'attribution des statuts et de la modification des profils.
  - **Intégrité référentielle stricte :** Clés étrangères et contraintes de cascade garantissant la cohérence des relations entre catégories, auteurs et publications.
  - **Compatibilité parfaite avec Eloquent :** Prise en charge native complète des migrations de schéma et des index d'optimisation de requêtes.
- **Bénéfice direct pour le projet :** Fiabilité industrielle, déploiement aisé sur tout serveur web et coûts d'exploitation nuls en environnement open source.

### C. Framework CSS & Design System : Tailwind CSS avec Preline UI
- **Rôle dans l'architecture :** Système de design, mise en page responsive et bibliothèque de composants visuels intégrés aux vues Blade.
- **Arguments de justification rationnelle :**
  - **Approche Utility-First (Tailwind CSS) :** Supprime l'accumulation historique de feuilles de style CSS monolithiques et non maintenables. Les styles sont appliqués directement dans les vues, évitant les effets de bord de cascade.
  - **Composants Prêts à l'Emploi (Preline UI) :** Fournit un ensemble de composants professionnels accessibles (barres de navigation, cartes d'articles, modales, formulaires, alertes) basés sur Tailwind, parfaitement adaptés aux applications web modernes.
  - **Optimisation drastique en production :** L'outil de compilation Vite purge automatiquement l'ensemble des classes inutilisées, produisant un fichier CSS final ultraléger.
- **Bénéfice direct pour le projet :** Vitesse de conception décuplée, esthétique soignée et temps de chargement des pages optimal.

### D. Frontend Réactif : Alpine.js
- **Rôle dans l'architecture :** Gestion de l'interactivité dynamique côté client (menus déroulants, modales de confirmation, filtres asynchrones).
- **Arguments de justification rationnelle :**
  - **Légèreté exceptionnelle :** Bibliothèque déclarative d'environ 15 Ko minifiée, sans runtime lourd ni virtual DOM consommateur de ressources.
  - **Intégration directe dans le balisage Blade :** La logique interactive est déclarée au sein des attributs HTML (`x-data`, `x-on`, `x-show`), préservant une source unique de vérité sans découplage complexe de fichiers JavaScript.
  - **Alternative sobre aux SPA :** Évite la surcomplexité, les coûts d'orchestration d'API séparée et les problématiques de référencement (SEO) inhérentes aux frameworks lourds (React ou Vue).
- **Bénéfice direct pour le projet :** Expérience utilisateur fluide et dynamique sans ajouter de dette technique frontend.

### E. Sécurité & Gestion des Accès : Spatie Laravel-Permission & Policies
- **Rôle dans l'architecture :** Contrôle d'accès basé sur les rôles (RBAC) et autorisation granulaire au niveau des modèles.
- **Arguments de justification rationnelle :**
  - **Standard reconnu de la communauté :** Solution éprouvée pour affecter des rôles (Lauréat, Modérateur, Administrateur) et des permissions précises.
  - **Politiques déclaratives (Laravel Policies) :** Vérification centralisée des droits directement liée aux actions métier (ex: seul l'auteur ou un modérateur peut modifier un article).
- **Bénéfice direct pour le projet :** Cloisonnement étanche des fonctionnalités et traçabilité immédiate des autorisations.

### F. Outillage d'Ingénierie & Automatisation : Antigravity, Composer, NPM & Git
- **Rôle dans l'architecture :** Gestion des dépendances, cycle de vie du code et assistance au respect des normes.
- **Arguments de justification rationnelle :**
  - Gestion unifiée des paquets backend (`composer.json`) et frontend (`package.json`).
  - Suivi de version rigoureux sous Git avec convention de branches (`sprint[N]`).
  - Assistance intelligente permanente via les compétences et règles de l'Agent Antigravity pour garantir la qualité documentaire et logicielle.

---

## 3. Qualité & Tests Automatisés (TDD)

Le projet applique une démarche **TDD (Test-Driven Development)** afin de sécuriser chaque incrément de sprint.

### Cycle TDD appliqué :
1. **Red** : écrire un test décrivant le comportement attendu et constater son échec.
2. **Green** : implémenter la solution minimale qui fait réussir le test.
3. **Refactor** : améliorer le code sans modifier le comportement, puis relancer la suite.

Les scénarios prioritaires sont l'accès aux seuls articles publiés, la recherche, le filtrage par catégorie, l'authentification, les autorisations d'administration, les transitions de statut et la validation des données. Les tests sont exécutés avec **PHPUnit** ou **Pest**.

Depuis le terminal PowerShell, la suite se lance avec :
```powershell
php artisan test
```

---

## 4. Environnement de Développement

L'environnement cible est **Windows** avec un terminal **PowerShell**. Il réunit les outils nécessaires au développement, à l'exécution, aux tests et au versionnement du projet.

| Outil | Rôle | Justification |
| --- | --- | --- |
| Windows | Système d'exploitation de l'équipe | Fournit l'environnement de travail retenu pour le projet et ses outils. |
| PowerShell | Terminal et automatisation | Permet d'exécuter les commandes Laravel, PHP, Node.js, Git et les scripts de projet. |
| Composer | Gestionnaire de dépendances PHP | Installe Laravel et les bibliothèques backend en respectant les versions déclarées. |
| Node.js et npm | Gestion des dépendances et ressources frontend | Permet de compiler ou préparer Tailwind CSS, Preline UI et les ressources frontend. |
| Git | Versionnement distribué | Trace les changements, facilite le travail par branches et permet de revenir sur une version validée. |
| GitHub CLI (`gh`) | Interaction avec le dépôt distant | Facilite la publication, la gestion des issues et le suivi du travail depuis le terminal. |

---

## 5. Synthèse de l'Évaluation

L'évaluation globale confirme la complémentarité de l'assemblage technique retenu :
- **Laravel 13 :** Note maximale pour la sécurité native, l'expressivité et la rapidité de développement.
- **MySQL :** Note maximale pour l'intégrité relationnelle et la maturité ACID.
- **Tailwind CSS & Preline UI :** Note maximale pour la cohérence visuelle et la légèreté de l'empreinte CSS.
- **Alpine.js :** Note maximale pour la sobriété et l'adéquation au rendu serveur Blade.
- **Spatie RBAC :** Note maximale pour la robustesse des contrôles d'accès.

Ce socle technique garantit un développement rapide, un code lisible et un produit final performant, sécurisé et pérenne.
