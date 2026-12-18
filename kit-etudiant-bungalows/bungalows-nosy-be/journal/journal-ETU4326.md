# Journal de bord individuel

**Nom et prénom :** ANDRIANANTENAINA Noah
**Numéro étudiant :** ETU4326
**Binôme avec :** HERINIAINA Fiorenantsoa Mitia (ETU4098)

## Mode d'emploi

1. Copiez ce modèle sous le nom `journal-ETU` suivi de **votre** numéro, par exemple `journal/journal-ETU1234.md`. Chaque personne du binôme tient **son propre** journal : deux fichiers, aucun conflit à la fusion.
2. Remplissez-le **au fil du travail**, une ligne par commit important (au moins un par tâche, et un par relecture croisée).
3. Le hash s'obtient avec `git log --oneline` : recopiez les 7 premiers caractères du commit qui contient le travail décrit. Il n'est connu qu'après le commit : ajoutez-le au journal, puis validez le journal dans le commit suivant.
4. Validez et poussez le fichier avec le reste (`git push`) : il fait partie du dépôt public.

Messages de commit : une phrase courte en français, à l'infinitif ou au nom. Exemple : `Ajout du contrôle de capacité`.

## Journal

| N° | Date et heure           | Niveau | Tâche réalisée                                                                    | Hash du commit | Jeu d'essai vérifié | Remarque                              |
|---|-------------------------|--------|-----------------------------------------------------------------------------------|----------------|---|---------------------------------------|
| 0 | *(exemple)* 18/12 10h50 | 1      | Contrôle de capacité (R3)                                                         | `a1b2c3d`      | Vanille 2/5 : refus | Oubli de l'arrondi supérieur, corrigé |
| 1 | 18/12 12h32 | 1 | Validation des dates et de l'arrivée (R1) | a5f5512 | 2027-02-30 : refus ; arrivée avant le jour simulé : refus | Les refus de date arrêtent les autres contrôles. |
| 2 | 18/12 13h43 | 1 | Contrôle de capacité (R3) | 385df98 | Ylang, 1 adulte et 3 enfants : refus (3 places) | Les enfants sont comptés avec l'arrondi supérieur. |
| 3 | 18/12 14h59 | 2 | Tarification selon la saison (R5) | c6c1f00 | Ylang, nuit du 15/07/2027 : 180 000 Ar (120 000 × 150 %) | La saison est cherchée pour chaque nuit. |
| 4 | 18/12 15h25 | 2 | Majoration de week-end (R6) | b47a35b | Ylang, vendredi 16/07/2027 : 216 000 Ar | Coefficients saison et week-end multipliés. |
| 5 | 18/12 15h32 | 2 | Séjour minimal (R7) | 46f02f6 | 14→16/07/2027 : refus, 3 nuits minimum | Une nuit du 15/07 est en haute saison. |
| 6 | 18/12 15h58 | 3 | Pénalité d'annulation (R13) | 4b965e6 | 10/01 annulé le 03/01 : 30 %, pénalité 136 800 Ar, remboursement 200 Ar | Calcul effectué sur le net. |
| 7 | 18/12 16h06 | 3 | Seuils haute saison de l'annulation (R14) | 80ffb2c | Arrivée 10/08, annulation le 28/07 : 13 jours, pénalité 70 % | Seule la nuit d'arrivée détermine les seuils. |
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
| 1 | `niveau-1` | 12f28a8 |
| 2 | `niveau-2` | 46f02f6 |
| 3 | `niveau-3` | e58907f |
