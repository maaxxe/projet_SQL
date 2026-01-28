<?php
// code de connexion à la base de données
if(isset($_POST['txtName'])) {
    // connexion à la base de données
    $con = mysqli_connect('localhost', 'root', '', 'db_contact');

    // vérification de la connexion
    if (!$con) {
        die("Erreur de connexion à la base de données: " . mysqli_connect_error());
    }

    // Récupérer les données du formulaire
    $txtName = $_POST['txtName'];
    $txtPassword = $_POST['txtpassword']; // Renommé txtPassword en txtpassword pour correspondre au formulaire

    // Vérifier si les identifiants sont valides
    $query = "SELECT * FROM `admin` WHERE `afldName` = '$txtName' AND `afldPassword` = '$txtPassword'";
    $result = mysqli_query($con, $query);

    // Vérifier si une entrée correspondante est trouvée
    if(mysqli_num_rows($result) > 0) {
        // Les identifiants sont valides, insérer les données de contact
        $sql = "INSERT INTO `tbl_contact` (`Id`, `afldName`,  `afldPassword`) VALUES ('0', '$txtName', '$txtPassword')";
        
        // Redirection vers une autre page
       header("Location: affichage_admin.html");
        exit();
    } else {
        // Identifiants invalides
        echo "Identifiant ou mot de passe incorrect. <a href='affichage.html'>Retourner à la page de connexion</a>"; 
		
    }

    // Fermer la connexion à la base de données
    mysqli_close($con);
} else {
    echo "Êtes-vous un visiteur authentique ?";
}
?>
