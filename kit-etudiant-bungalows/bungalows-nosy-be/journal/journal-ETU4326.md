# Journal de bord individuel

**Nom et prénom :** NOM Prénom
**Numéro étudiant :** ETU0000
**Binôme avec :** NOM Prénom (ETU0000)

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
| 1 | 18/12 - 10h40->12h35    | 1      | R1:vraies dates- L'arrivée n'est pas dans le passé-départ est strictement après l'arrivée | a5f5512        | | seulement la verification             |
| 2 | 18/12 - 13h00->13h42    | 1      | R3:Capacité                                                                                |            385df98    | |                                       |
| 3 |        18/12 - 13h42->15h02                  |     2   |          R5:Saison avec remise                                                                         |       c02824b         | |                                       |
| 4 |        18/12 - 15h02->15h26                  |     2   |          R6:Weekend 20%                                                                |       c6c1f00         | |                                       |
| 5 |        18/12 - 15h26->15h34                  |     2   |          R7:Sejour Minimale                                                                         |       46f02f6         | |                                       |
| 6 |        18/12 - 15h34->15h58                  |     3   |          R13:Penalite d'annulation                                                                         |       4b965e6         | |       
| 7 |        18/12 - 15h58->16h10                  |     3   |          R14:Avec haute saison                                                                        |       80ffb2c         | |   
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
