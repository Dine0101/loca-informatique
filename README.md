# Loc'Informatique
Location de matériel informatique : Laravel (API + Sanctum) · Vue 3 · MySQL.

## Installation
Prérequis : PHP ≥ 8.2, Composer, Node ≥ 20, MySQL 8.
```bash
./scripts/setup.sh          # crée Laravel dans ./app, copie le code de ./overlay, migre et seed
cd app && php artisan serve # + npm run dev dans un 2e terminal
```
Tests : `cd app && php artisan test` (SQLite en mémoire). Back-office : /admin.
Comptes de test : admin@loc-informatique.test / client@loc-informatique.test — mot de passe `password`.

## Photos & paiement
- Photos : upload depuis /admin (stockées dans `storage/app/public/equipment`, lien créé par `php artisan storage:link`). Les tests d'upload exigent l'extension PHP **gd**.
- Paiement sans prestataire : carte **mode démo** (aucun débit, seuls les 4 derniers chiffres conservés), virement, ou paiement au retrait (l'admin clique « Marquer payé »). Pour accepter de vrais paiements par carte, il faudra intégrer un prestataire certifié PCI-DSS (Stripe, Mollie…).
