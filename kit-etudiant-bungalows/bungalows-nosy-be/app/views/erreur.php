<?php

if (!empty($resultat['erreurs'])) {
foreach ($resultat['erreurs'] as $erreur) {
echo $erreur;
}
} else {
echo "Toutes les dates sont valides !";
}