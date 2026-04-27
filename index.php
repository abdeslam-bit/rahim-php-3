<?php
echo "--------premiere question---------\n";

$note = 18; 

if ($note >= 18 && $note <= 20) {
    echo "Excellent\n";
} elseif ($note >= 16 && $note < 18) {
    echo "\nTrès Bien";
} elseif ($note >= 14 && $note < 16) {
    echo "Bien\n";
} elseif ($note >= 12 && $note < 14) {
    echo "Assez Bien\n";
} elseif ($note >= 10 && $note < 12) {
    echo "Passable\n";
} elseif ($note >= 0 && $note < 10) {
    echo "Ajourné\n";
} else {
    echo "Note invalide\n";
}

echo "--------deuxieme question---------\n";

// 2eme

$nombre = rand(1, 100);
echo $nombre . "\n";
if ($nombre % 3 == 0 && $nombre % 4 == 0) {
    echo "Le nombre est multiple de 3 et de 4\n";
} else {
    echo "Le nombre n'est pas multiple de 3 et de 4\n";
}

echo "--------troisieme question---------\n";
$nombre1 = 10;
$nombre2 = 5;
$operation = "-";

switch ($operation) {
    case "+":
        $resultat = $nombre1 + $nombre2 . "\n";
        break;

    case "-":
        $resultat = $nombre1 - $nombre2 . "\n";
        break;

    case "*":
        $resultat = $nombre1 * $nombre2 . "\n";
        break;

    case "/":
        if ($nombre2 != 0) {
            $resultat = $nombre1 / $nombre2 . "\n";
        } else {
            $resultat = "Division par zéro impossible\n";
        }
        break;

    default:
        $resultat = "Opération invalide\n";
}

echo "Résultat : " . $resultat . "\n";

echo "--------quatrieme question---------\n";
echo "avec while:\n";
$valeurInitiale = rand(1001, 2999);
$compteur = 0;
$tirage = 0;

while ($tirage != $valeurInitiale) {
    $tirage = rand(1001, 2999);
    $compteur++;
}

echo "Valeur initiale : $valeurInitiale" . "\n";
echo "Trouvée en $compteur itérations\n";

echo "avec do while:\n";
$valeurInitiale = rand(1001, 2999);
$compteur = 0;

do {
    $tirage = rand(1001, 2999);
    $compteur++;
} while ($tirage != $valeurInitiale);

echo "Valeur initiale : $valeurInitiale" . "\n";
echo "Trouvée en $compteur itérations\n";


echo "--------sinquieme question---------\n";

$nombre = 28;
$estPremier = true;

if ($nombre < 2) {
    $estPremier = false;
} else {
    for ($i = 2; $i < $nombre; $i++) {
        if ($nombre % $i == 0) {
            $estPremier = false;
            break;
        }
    }
}

if ($estPremier) {
    echo "$nombre est premier\n";
} else {
    echo "$nombre n'est pas premier\n";
}

echo "--------sinquieme question---------\n";

$debut = microtime(true);

for ($i = 0; $i < 1000000; $i++) {
    $x = $i * 2;
}

$fin = microtime(true);

$temps = $fin - $debut;

echo "Temps d'exécution : " . $temps . " secondes\n";

echo "=================deueieme exercice:==================\n";
$wilayas = [
    "Alger" => 16,
    "Oran" => 31,
    "Constantine" => 25,
    "Adrar" => 1,
    "Setif" => 19
];

$wilayas["Blida"] = 9;

unset($wilayas["Adrar"]);

$max = max($wilayas);
$min = min($wilayas);

echo "Max code: " . $max . "\n";
echo "Min code: " . $min . "\n";

ksort($wilayas);

echo "Tri alphabétique (noms) \n";
print_r($wilayas);

asort($wilayas);

echo "Tri par code croissant :\n";
print_r($wilayas);

echo "exercice n 03:";



$fichierLecture = fopen("fdecimal.txt", "r");
if (!$fichierLecture) {
    die("Erreur lors de l'ouverture du fichier fdecimal.txt");
}

$fichierEcriture = fopen("fhexadecimal.txt", "w");

if (!$fichierEcriture) {
    die("Erreur lors de la création du fichier fhexadecimal.txt");
}

while (($ligne = fgets($fichierLecture)) !== false) {
    $ligne = trim($ligne);

    if ($ligne !== "") {
        // Conversion décimal → hexadécimal
        $hex = base_convert($ligne, 10, 16);

        // Écrire dans le fichier
        fwrite($fichierEcriture, $hex . "\n");
    }
}

// Fermer les fichiers
fclose($fichierLecture);
fclose($fichierEcriture);

echo "Conversion terminée avec succès !";


echo "\nexercice n 04:\n";

$chaine = "123456";

if (ctype_digit($chaine)) {
    echo "La chaîne contient uniquement des chiffres\n";
} else {
    echo "La chaîne contient autre chose que des chiffres\n";
}
// 2
$chaine = "Bonjour & bienvenue";

if (strpos($chaine, "&") !== false) {
    echo "Le caractère & existe dans la chaîne\n";
} else {
    echo "Le caractère & n'existe pas\n";
}
// 3

$numero = "+213 12 34 56 78 90";

$pattern = "/^\+[0-9]{2,3}( [0-9]{2}){5}$/";

if (preg_match($pattern, $numero)) {
    echo "Numéro valide\n";
} else {
    echo "Numéro invalide\n";
}
// 4
$numeros = [
    "+213 12 34 56 78 90",
    "+33 11 22 33 44 55",
    "+213 98 76 54 32 10",
    "+49 10 20 30 40 50",
    "+33 66 77 88 99 00"
];

$statistiques = [];

foreach ($numeros as $num) {
    // Extraire l'indicatif pays
    if (preg_match("/^\+([0-9]{2,3})/", $num, $matches)) {
        $codePays = $matches[1];

        // Compter les occurrences
        if (isset($statistiques[$codePays])) {
            $statistiques[$codePays]++;
        } else {
            $statistiques[$codePays] = 1;
        }
    }
}

// Affichage
echo "Statistiques des pays : <br>";
foreach ($statistiques as $pays => $count) {
    echo "Code +$pays : $count numéro(s)<br>";
}
?>