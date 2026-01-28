<?php
// Connexion à la base de données
$con = mysqli_connect('localhost', 'root', '', 'db_contact');

// Vérification de la connexion
if (!$con) {
    die("La connexion à la base de données a échoué: " . mysqli_connect_error());
}

// Récupération des données du formulaire
if(isset($_POST['txtName'], $_POST['txtdatefin'], $_POST['txtdatedebut'])) {
    $txtName = $_POST['txtName'];
    $txtdatefin = $_POST['txtdatefin'];
    $txtNewDate = $_POST['txtdatedebut'];

    // Requête SQL pour mettre à jour le numéro de téléphone et la date de début
    $sql = "UPDATE `tbl_contact` SET `flddatefin` = ' $txtdatefin', `flddatedebut` = '$txtNewDate' WHERE `fldName` = '$txtName'";

    // Exécution de la requête SQL
    if (mysqli_query($con, $sql)) {
        echo "Le numéro de téléphone et la date de début pour $txtName ont été mis à jour avec succès.";
    } else {
        echo "Erreur lors de la mise à jour du numéro de téléphone et de la date de début : " . mysqli_error($con);
    }
} else {
    echo "Veuillez saisir un nom, un nouveau numéro de téléphone et une nouvelle date de début.";
}

// Fermeture de la connexion à la base de données
mysqli_close($con);
?>
