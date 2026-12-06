# Maintenance CinéTech

## Backlog qualifié

| # | Ticket | Type ISO | Sévérité | Prio | Lot | État au 06/12 |
|---|---|---|---|---|---|---|
| 01 | Erreur 500, film sans réalisateur | Corrective | Bloquante | P0 | v1.0.1 | Ouvert (pas de champ réalisateur dans le code actuel) |
| 02 | Lenteur du catalogue | Corrective | Majeure | P1 | v1.0.1 | Ouvert : jointure en place, temps non mesuré |
| 03 | Moyenne des notes fausse | Corrective | Mineure | P1 | v1.0.1 | Ouvert |
| 04 | XSS sur les avis | Corrective | Bloquante | P0 | v1.0.1 | Ouvert : Twig échappe, test sur un avis à faire |
| 05 | Suppression d'avis en GET | Corrective | Majeure | P1 | v1.0.1 | Ouvert (pas de suppression d'avis dans le code actuel) |
| 06 | Profil d'un tiers modifiable | Corrective | Bloquante | P0 | v1.0.1 | Ouvert (pas de page profil dans le code actuel) |
| 07 | Fin de support PHP 8.2 | Adaptative | Majeure | P1 | v1.1.0 | Livré : PHP 8.4 minimum |
| 08 | Dépendances vulnérables | Corrective | Majeure | P1 | v1.0.1 | Livré : composer audit sans alerte |
| 09 | Filtres genre et note | Évolutive | Mineure | P2 | v1.1.0 | Ouvert |
| 10 | Liste « À voir plus tard » | Évolutive | Mineure | P2 | v1.1.0 | Livré : watchlist |
| 11 | Billetterie VIP | Évolutive | Mineure | P3 | v2.0.0 | Ouvert, planifié |
| 12 | Code legacy et coquille | Préventive | Cosmétique | P3 | v1.1.0 | Ouvert |

## Traitement d'un ticket
1. Issue qualifiée : type, sévérité, priorité, jalon.
2. Branche dédiée, correctif et test de non-régression.
3. Pull Request avec `Closes #XX` (numéro de l'issue GitHub).
4. `php bin/phpunit` et `composer audit` avant fusion.

## Lots
- v1.0.1 : correctifs et sécurité.
- v1.1.0 : évolutions, adaptation et prévention.
- v2.0.0 : billetterie VIP.
