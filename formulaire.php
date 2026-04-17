<?php
include('connexion.php');

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $nom = $_POST['nom'];
    $email = $_POST['email'];
    $tel = $_POST['tel'];
    $contenu = $_POST['contenu'];
    $formation = $_POST['formation'];

    try {
        $sql = "INSERT INTO MESSAGECONTACT (Nom, Email, NoTel, Contenu, IdFormation) VALUES (:nom, :email, :tel, :contenu, :formation)";
        $stmt = $cnn->prepare($sql);
        $stmt->bindParam(':nom', $nom, PDO::PARAM_STR);
        $stmt->bindParam(':email', $email, PDO::PARAM_STR);
        $stmt->bindParam(':tel', $tel, PDO::PARAM_STR);
        $stmt->bindParam(':contenu', $contenu, PDO::PARAM_STR);
        $stmt->bindParam(':formation', $formation, PDO::PARAM_STR);
        $stmt->execute();

        
        header("Location: contact.php?status=success");
    } catch (PDOException $e) {
        
        header("Location: contact.php?status=error");
    }
    exit;
}
?>
