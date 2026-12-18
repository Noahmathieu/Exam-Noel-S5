# Journal d'usage de l'IA individuel

**Nom et prénom :** HERINIAINA Fiorenantsoa Mitia
**Numéro étudiant :** ETU4098
**Binôme avec :** ANDRIANANTENAINA Noah (ETU4326)

## Règle

L'usage d'un assistant IA est **autorisé, à condition de le déclarer** dans ce journal. Vous restez responsable du code livré : vous devez pouvoir l'expliquer et le modifier en séance.

À déclarer : chaque échange qui a influencé le code, les jeux d'essai, la table de décision, les notes ou les réponses aux questions. Une ligne par échange important (pas par message). Si vous n'avez pas utilisé d'IA, écrivez-le en une phrase dans la section « Journal ».

## Mode d'emploi

Copiez ce modèle sous le nom `journal-ia-ETU` suivi de **votre** numéro, par exemple `journal/journal-ia-ETU1234.md`. Chaque personne du binôme tient son propre fichier. Validez-le et poussez-le avec le reste (`git push`) : il fait partie du dépôt public.

## Journal

| N° | Heure | Outil et modèle | Demande (résumé en une phrase) | Réponse : gardée, modifiée ou rejetée | Vos modifications | Vérification faite (jeu d'essai, relecture) | Hash du commit |
|---|---|---|---|---|---|---|---|
| 0 | *(exemple)* 11h10 | Assistant X, modèle Y | Condition de chevauchement de deux périodes | Modifiée | `<=` remplacé par `<` après le tableau à la main | Tableau de l'énoncé : 4 cas sur 4 | `a1b2c3d` |
| 1 |11h | Notebooklm||expliquer chevauchement R2 |gardée | |7f4f445 |
| 2 |12h15 |Gemini | Validation requete|gardée | aucune|jeu d'essai |7f4f445 |
| 3 |13:40 |Gemini |Fonction php arrondissement |gardée |aucune |jeu d'essai |827f9f9 |
| 4 |13:50 |Gemini |signification hautesaison |gardée |aucune |jeu d'essai |e78eb92 |
| 5 |14:30 |Gemini |logique remuse non cumulé |gardée |aucune |jeu d'essai |a53cade |
| 6 |15:06 |Gemini |signification de DateTimeImmutable |gardée |aucune | | |
| 7 |15:20 |Gemini |Transction |gardée |aucune | | d2e86be|
| 8 |18/12 16:38 |ChatGPT |Synchroniser les calculs, routes et vues des niveaux 1 à 3 sans restructurer le projet |Corrections gardées et adaptées au code existant |Ajout de `Tarif`, raccordement aux classes et aux champs SQL, synchronisation additive de SQLite, affichage des messages et script de concurrence |Devis A–H conformes ; tests HTTP de refus, réservation/annulation/réservation à nouveau sur copie temporaire ; concurrence vérifiée |À renseigner après commit |

## Bilan personnel (trois à cinq lignes)

1. Un cas où l'IA s'est trompée, et comment vous l'avez repéré :
2. Une chose comprise grâce à elle :L'intérêt de DateTimeImmutable (!Y-m-d), de ceil (casté en int) et de BEGIN IMMEDIATE pour verrouiller une transaction SQLite.
3. Une règle (R1 à R15) que vous savez maintenant expliquer sans elle :l'acompte vaut 30 % du net (hors taxe) arrondi au millier supérieur, plafonné au net, ou 100 % du net si l'arrivée est à moins de 7 jours.

## Déclaration

- [ ] Ce journal est complet : renseigner le hash du commit et compléter le bilan personnel après relecture.
- [x] Je peux expliquer l'ensemble du code livré.
