# Journal de bord individuel

**Nom et prénom :** HERINIAINA Fiorenantsoa Mitia
**Numéro étudiant :** ETU4098
**Binôme avec :** ANDRIANANTENAINA Noah (ETU4326)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure | Niveau | Tâche réalisée | Hash du commit | Jeu d'essai vérifié | Remarque |
|---|---|---|---|---|---|---|
| 0 | *(exemple)* 18/12 10h50 | 1 | Contrôle de capacité (R3) | `a1b2c3d` | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 |18/12  |1 |Disponibilité (R2) |7f4f445 |Ylang 14→16 janv. : occupé ; 13→15 : occupé ; 16→18 : disponible ; fermeture Vanille : bloquée, bornes : disponibles| Vérifié directement sur SQLite en mémoire avec les données seed |
| 2 | 18/12 13h44 | 2 | Remise de longue durée (R8) | 827f9f9 | Sous-total 1 000 000 Ar, 7 nuits : remise 100 000 Ar, net 900 000 Ar | 10 % à partir de 7 nuits. |
| 3 | 18/12 14h13 | 2 | Remise de fidélité (R9) | e78eb92 | Faly, 5 séjours terminés : 8 % hors haute saison ; 0 % avec une nuit le 15/07 | La fidélité est exclue dès qu'une nuit est en haute saison. |
| 4 | 18/12 14h46 | 2 | Choix de la remise non cumulable (R10) | a53cade | 7 nuits et 5 séjours : longue durée 10 % retenue face à fidélité 8 % | La remise la plus élevée est retenue. |
| 5 | 18/12 14h56 | 2 | Taxe de séjour (R11) | b3599a1 | 9 nuits, 2 adultes : 28 000 Ar | Taxe limitée aux 7 premières nuits. |
| 6 | 18/12 15h20 | 2 | Calcul de l'acompte (R12) | 143ddb6 | Net 1 001 000 Ar : 301 000 Ar ; arrivée à moins de 7 jours : 1 001 000 Ar | Arrondi au millier supérieur. |
| 7 | 18/12 15h54 | 3 | Réservation transactionnelle (R15) | d2e86be | concurrence.php : sans verrou 2 conflits ; avec verrou la seconde réservation est refusée | |
| 8 | 18/12 16h58 | 1–3 | Synchronisation des règles, routes et affichage | 745cda1 | Vérification de syntaxe de src/ et public/index.php : succès | Les routes utilisent les services métier communs. |



## Relectures croisées

À la fin de chaque niveau, relisez le code de votre binôme et notez ici une remarque.

| Niveau | Hash relu | Remarque faite à l'autre | Suite donnée (hash) |
|---|---|---|---|
| 1 | | | |
| 2 | | | |
| 3 | | | |

## Étiquettes de fin de niveau posées par moi

| Niveau | Étiquette Git | Hash |
|---|---|---|
| 1 | `niveau-1` |7f4f445 |
| 2 | `niveau-2` |143ddb6 |
| 3 | `niveau-3` |ae56816 |
