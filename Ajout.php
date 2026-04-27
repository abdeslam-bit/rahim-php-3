<?php
include "db.php";

if (isset($_POST['submit'])) {
    $nom = $_POST['nom'];
    $prenom = $_POST['prenom'];
    $role = $_POST['role'];
    $groupes = $_POST['groupes'];

    $sql = "INSERT INTO EquipeDW (Nom, Prenom, Role, GroupesEn)
            VALUES ('$nom', '$prenom', '$role', '$groupes')";

    $conn->query($sql);

    // header("Location: consultation.php");
}
?>

<!DOCTYPE html>
<html>
<head>
    <title>Ajouter Enseignant</title>
</head>
<body>

<h2>Ajouter un enseignant</h2>

<form method="POST">
    Nom: <input type="text" name="nom"><br><br>
    Prénom: <input type="text" name="prenom"><br><br>

    Rôle:
    <select name="role">
        <option>TP</option>
        <option>TD</option>
        <option>Cours</option>
    </select><br><br>

    Groupes: <input type="text" name="groupes"><br><br>

    <button type="submit" name="submit">Ajouter</button>
</form>

</body>
</html>