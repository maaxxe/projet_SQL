<?php
// Connexion à la base de données
$con = mysqli_connect('localhost', 'root', '', 'db_contact');

// Vérification de la connexion
if (!$con) {
    die("La connexion à la base de données a échoué: " . mysqli_connect_error());
}

// Vérification si le nom à supprimer est présent dans la requête POST
if(isset($_POST['txtNameToDelete'])) {
    // Récupération du nom à supprimer
    $txtNameToDelete = $_POST['txtNameToDelete'];

    // Requête SQL pour supprimer la ligne correspondant au nom
    $sql = "DELETE FROM `tbl_contact` WHERE `fldName` = '$txtNameToDelete'";

    // Exécution de la requête SQL
    if (mysqli_query($con, $sql)) {
        echo "L'enregistrement avec le nom $txtNameToDelete a été supprimé avec succès.";
    } else {
        echo "Erreur lors de la suppression de l'enregistrement: " . mysqli_error($con);
    }
} else {
    echo "Aucun nom à supprimer n'a été spécifié.";
}

// Fermeture de la connexion à la base de données
mysqli_close($con);
?>
