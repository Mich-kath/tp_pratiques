<?php
/*
include 'connexion.php';

if(isset($_POST['submit'])) {
    // Récupération des données du formulaire
    $chauffeur_id = (int)$_POST['chauffeur_id'];
    
    // Vérification si le chauffeur existe déjà
    $req = "SELECT chauffeur_id,nom FROM chauffeurs WHERE chauffeur_id = '$chauffeur_id'";
    $result = mysqli_query($connexion, $req);
    
    if(mysqli_num_rows($result) == 0) {
        // Insertion du chauffeur et mise à jour du statut à 'en cours'
        $req = "INSERT INTO chauffeurs (chauffeur_id,nom, statut) VALUES ('$chauffeur_id', 'Chauffeur $chauffeur_id', 'en cours')";
        mysqli_query($connexion, $req);
        
        // Header redirection après succès
        header('Location: affecter_chauffeur.php?success=1');
    } else {
        header('Location: affecter_chauffeur.php?error=1');
    }
}

// Redirection si pas de POST
header('Location: affecter_chauffeur.php');
*/


include 'connexion.php';

if (isset($_POST['submit'])) {

    // Conversion en entier pour éviter les injections SQL
    $course_id    = (int) $_POST['course_id'];
    $chauffeur_id = (int) $_POST['chauffeur_id'];

    if ($course_id > 0 && $chauffeur_id > 0) {

        // Mise à jour : affecter le chauffeur et passer le statut à "en_cours"
        $requete = "UPDATE courses
                    SET chauffeur_id = $chauffeur_id, statut = 'en cours'
                    WHERE course_id = $course_id AND statut = 'en attente'";

        $execution = mysqli_query($connexion, $requete);

        if ($execution && mysqli_affected_rows($connexion) > 0) {
            header("location: affecter_chauffeur.php?success=1");
        } else {
            header("location: affecter_chauffeur.php?error=1");
        }

    } else {
        header("location: affecter_chauffeur.php?error=1");
    }

} else {
    header("location: affecter_chauffeur.php");
}

?>

