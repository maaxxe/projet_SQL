<?php
// Fonction pour exécuter une requête SQL et obtenir les résultats
function executeQuery($con, $sql_query) {
    $result = mysqli_query($con, $sql_query);
    if (!$result) {
        die("Erreur lors de l'exécution de la requête : " . mysqli_error($con));
    }
    return $result;
}

// Fonction pour afficher un tableau HTML à partir des résultats de la requête
function displayTable($result, $headers) {
    echo "<table>";
    echo "<tr>";
    foreach ($headers as $header) {
        echo "<th>$header</th>";
    }
    echo "</tr>";
    while ($row = mysqli_fetch_assoc($result)) {
        echo "<tr>";
        foreach ($row as $key => $value) {
            echo "<td>" . (isset($value) ? $value : '') . "</td>";
        }
        echo "</tr>";
    }
    echo "</table>";
}

// Connexion à la base de données
$con = mysqli_connect('localhost', 'root', '', 'db_contact');

// Vérification de la connexion
if (!$con) {
    die("Erreur de connexion à la base de données: " . mysqli_connect_error());
}

// Requêtes SQL pour récupérer les informations personnelles et les horaires
$sql_personal = "SELECT fldName, fldEmail, fldPhone, password, fldMessage FROM tbl_contact";
$sql_schedule = "SELECT fldName, flddatedebut, flddatefin FROM tbl_contact WHERE flddatedebut IS NOT NULL AND flddatefin IS NOT NULL";

// Exécution des requêtes
$result_personal = executeQuery($con, $sql_personal);
$result_schedule = executeQuery($con, $sql_schedule);

// Début de la page HTML
echo "<!DOCTYPE html>";
echo "<html lang='en'>";
echo "<head>";
echo "<meta charset='UTF-8'>";
echo "<meta name='viewport' content='width=device-width, initial-scale=1.0'>";
echo "<title>Display Contacts</title>";
echo "<style>";
echo "table { border-collapse: collapse; width: 100%; }";
echo "th, td { border: 1px solid #dddddd; text-align: left; padding: 8px; }";
echo "th { background-color: #f2f2f2; }";
echo "</style>";
echo "</head>";
echo "<body>";

// Affichage du tableau pour les informations personnelles
echo "<h2>Informations Personnelles</h2>";
displayTable($result_personal, ["Nom", "Email", "Téléphone", "Password", "Message"]);

// Affichage du tableau pour les horaires
echo "<h2>Horaires</h2>";
displayTable($result_schedule, ["Nom", "Date début", "Date fin"]);

// Fin de la page HTML
echo "</body>";
echo "</html>";

// Fermeture de la connexion à la base de données
mysqli_close($con);
?>
