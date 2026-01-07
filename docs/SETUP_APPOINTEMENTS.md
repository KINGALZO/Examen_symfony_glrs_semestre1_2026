# Mise en place - Gestion des rendez-vous

Étapes pour activer les nouvelles entités et fixtures :

1. Créer et exécuter la migration :

   php bin/console doctrine:migrations:diff
   php bin/console doctrine:migrations:migrate

2. Charger les fixtures (créent des patients et un compte secrétaire) :

   php bin/console doctrine:fixtures:load

3. Comptes de test fournis par la fixture :

   - Patient : `moussa.d@example.test` / `password`
   - Secrétaire : `secretaire@example.test` / `secretairepass`

4. Routes principales :

   - Inscription : /register
   - Connexion : /login
   - Créer une demande : /rv/new (patient connecté)
   - Mes rendez-vous : /profil/mes-rendezvous (patient)
   - Tableau secrétaire : /secretaire/demandes (ROLE_SECRETAIRE)

Notes :
- Le formulaire d'enregistrement des RV est conforme à la maquette : quatre bandes déroulantes (date, type RV + bouton d'options, type de prestation, spécialité) et un bouton de validation.
- Pour les menus déroulants dynamiques, un contrôleur Stimulus `rv-form` est fourni dans `assets/controllers/rv_form_controller.js`.
